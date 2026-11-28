<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Ue;
use App\Services\AttachmentUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class EvenementController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Evenement::class);

        $evenements = Evenement::with('respo.user', 'attachments', 'ecu.ue')
            ->orderByDesc('date')->paginate(10);

        return view('evenements.index', compact('evenements'));
    }

    public function show(Request $request, Evenement $evenement)
    {
        Gate::authorize('view', $evenement);

        $evenement->load('respo.user', 'attachments');

        // Seulement la note de l'utilisateur connecté : jamais celles des autres élèves
        $maNote = $evenement->notes()->where('user_id', $request->user()->id)->first();
        $nbNotes = $evenement->notes()->whereNotNull('note')->count();

        return view('evenements.show', compact('evenement', 'maNote', 'nbNotes'));
    }

    public function create()
    {
        Gate::authorize('create', Evenement::class);

        $ues = Ue::with('ecus')->orderBy('code')->get();

        return view('evenements.create', compact('ues'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Evenement::class);

        // Contrôle avant toute écriture (base ou disque)
        $respo = $request->user()->respo;
        abort_if($respo === null, 403);

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'date' => ['required', 'date'],
            'ecu_id' => ['required', 'integer', 'exists:ecus,id'],
            'pourcentage' => ['required', 'numeric', 'gt:0', 'lte:100'],
            ...AttachmentUploader::rules(),
        ]);
        $deja = Evenement::totalPourcentage((int) $validated['ecu_id']);
        if ($deja + $validated['pourcentage'] > 100 + 0.0001) {
            return back()->withInput()->withErrors([
                'pourcentage' => 'Cette matière n’a plus que '.max(0, round(100 - $deja, 2)).' % disponibles.',
            ]);
        }

        $evenement = new Evenement(Arr::except($validated, ['files', 'remove_attachments']));
        $evenement->respo_id = $respo->id;   // décidé par le serveur, jamais par le formulaire
        $evenement->save();

        app(AttachmentUploader::class)->sync($request, $evenement);

        return redirect()->route('evenements.show', $evenement)
            ->with('status', 'Événement créé.');
    }

    public function edit(Evenement $evenement)
    {
        Gate::authorize('update', $evenement);

        $evenement->load('attachments');
        $ues = Ue::with('ecus')->orderBy('code')->get();

        return view('evenements.edit', compact('evenement', 'ues'));
    }

    public function update(Request $request, Evenement $evenement)
    {
        Gate::authorize('update', $evenement);

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
            'date' => ['required', 'date'],
            'ecu_id' => ['required', 'integer', 'exists:ecus,id'],
            'pourcentage' => ['required', 'numeric', 'gt:0', 'lte:100'],
            ...AttachmentUploader::rules(),
        ]);
        $deja = Evenement::totalPourcentage((int) $validated['ecu_id'], $evenement->id);
        if ($deja + $validated['pourcentage'] > 100 + 0.0001) {
            return back()->withInput()->withErrors([
                'pourcentage' => 'Cette matière n’a plus que '.max(0, round(100 - $deja, 2)).' % disponibles.',
            ]);
        }

        // Verrou : ce qui est DÉJÀ défini ne change plus ; on peut compléter ce qui manque
        if ($evenement->estPublie()) {
            $ecuChange = $evenement->ecu_id !== null
                && (int) $validated['ecu_id'] !== (int) $evenement->ecu_id;
            $pctChange = $evenement->pourcentage !== null
                && abs((float) $validated['pourcentage'] - (float) $evenement->pourcentage) > 0.0001;

            if ($ecuChange || $pctChange) {
                return back()->withInput()->withErrors([
                    'pourcentage' => 'Cet événement est publié : sa matière et son poids ne peuvent plus changer.',
                ]);
            }
        }
        $uploader = app(AttachmentUploader::class);

        if ($uploader->exceedsLimit($request, $evenement)) {
            return back()->withInput()
                ->withErrors(['files' => 'Maximum 5 pièces jointes au total.']);
        }

        $evenement->update(Arr::except($validated, ['files', 'remove_attachments']));
        $uploader->sync($request, $evenement);

        return redirect()->route('evenements.show', $evenement)
            ->with('status', 'Événement modifié.');
    }

    public function publier(Request $request, Evenement $evenement)
    {
        Gate::authorize('update', $evenement);

        // Sans matière ni pourcentage, ces notes ne compteraient dans aucune moyenne
        if ($evenement->ecu_id === null || $evenement->pourcentage === null) {
            return back()->withErrors([
                'publication' => 'Définis la matière et le poids de l’événement avant de publier.',
            ]);
        }

        if (! $evenement->estPublie()) {
            $evenement->forceFill(['publie_le' => now()])->save();
        }

        return back()->with('status', 'Notes publiées : les élèves peuvent les consulter.');
    }

    public function destroy(Evenement $evenement)
    {
        Gate::authorize('delete', $evenement);

        $evenement->delete();   // le trait HasAttachments efface aussi les fichiers

        return redirect()->route('evenements.index')
            ->with('status', 'Événement supprimé.');
    }
}
