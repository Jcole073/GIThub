<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Note;
use App\Models\User;
use App\Services\MoyenneService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class NoteController extends Controller
{
    /**
     * L'élève connecté consulte SES notes publiées (le filtre est ici, pas dans la vue).
     */
    public function index(Request $request)
    {
        $notes = Note::visibles()                    // seulement les événements publiés
            ->with('evenement.ecu.ue')
            ->where('user_id', $request->user()->id) // le filtre est ICI, côté serveur
            ->whereNotNull('note')                   // une case vide = pas encore notée
            ->latest()
            ->get();
        // La même moyenne que « Mon espace » (poids des événements, des matières et des UE)
        $bulletin = app(MoyenneService::class)->bulletin($request->user());
        $moyenne = MoyenneService::tronque($bulletin['moyenne']);

        return view('notes.index', compact('notes', 'moyenne', 'bulletin'));
    }

    /**
     * Le responsable voit la liste des élèves avec une case de note à côté de chaque nom.
     */
    public function edit(Evenement $evenement)
    {
        Gate::authorize('create', Note::class); // saisir des notes = réservé au responsable

        $eleves = User::where('statut', 'user')
            ->orderBy('surname')
            ->orderBy('name')
            ->get();

        // [user_id => note] pour pré-remplir les cases déjà saisies
        $notes = Note::where('evenement_id', $evenement->id)->pluck('note', 'user_id');

        // Élèves sans note : une absence doit être saisie 0, sinon pas de verdict final
        $manquantes = $eleves->filter(fn ($e) => $notes->get($e->id) === null)->count();

        return view('notes.edit', compact('evenement', 'eleves', 'notes', 'manquantes'));
    }

    /**
     * Enregistre toutes les notes de l'événement en une fois.
     */
    public function update(Request $request, Evenement $evenement)
    {
        Gate::authorize('create', Note::class);

        $data = $request->validate([
            'notes' => ['required', 'array'],
            'notes.*' => ['nullable', 'numeric', 'between:0,20'],
        ]);

        // Le tableau vient du navigateur : on ne garde que les identifiants
        // qui correspondent vraiment à des élèves existants.
        $ids = array_map('intval', array_keys($data['notes']));
        $elevesValides = User::where('statut', 'user')
            ->whereIn('id', $ids)
            ->pluck('id');

        // Les notes déjà enregistrées de cet événement, en une seule requête
        $existantes = Note::where('evenement_id', $evenement->id)->get()->keyBy('user_id');

        // Une note à la fois avec save() : c'est ce qui déclenche le journal des corrections
        // (upsert() écrivait directement en base et le contournait).
        DB::transaction(function () use ($elevesValides, $data, $evenement, $existantes) {
            foreach ($elevesValides as $id) {
                $note = $existantes->get($id) ?? new Note;

                $note->evenement_id = $evenement->id;
                $note->user_id = $id;
                $note->note = $data['notes'][$id] ?? null;
                $note->save();
            }
        });

        return redirect()->route('evenements.show', $evenement)
            ->with('status', 'Notes enregistrées.');
    }
}
