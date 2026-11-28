<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Note;
use App\Models\Rendement;
use App\Services\MoyenneService;
use Illuminate\Http\Request;

class EspaceEleveController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        $notes = Note::query()                    // seulement les événements publiés
            ->with('evenement')
            ->where('user_id', $user->id)            // uniquement les notes de l'utilisateur connecté
            ->whereNotNull('note')                   // une case vide = pas encore notée
            ->get()
            ->sortByDesc(fn ($n) => $n->evenement->date)
            ->values();

        // Toujours pour l'utilisateur connecté : jamais d'identifiant lu dans l'adresse
        $bulletin = app(MoyenneService::class)->bulletin($user);
        $moyenne = MoyenneService::tronque($bulletin['moyenne']);
        $meilleure = $notes->max('note');

        $rendements = Rendement::where('user_id', $user->id)->latest()->get();

        $prochains = Evenement::whereDate('date', '>=', today())
            ->orderBy('date')->limit(3)->get();
        $bulletin = app(MoyenneService::class)->bulletin($request->user());

        // no-store : le navigateur ne garde pas la page en mémoire
        return response()
            ->view('espace.show', compact('user', 'notes', 'moyenne', 'meilleure', 'rendements', 'prochains', 'bulletin'))
            ->header('Cache-Control', 'no-store, private');
    }
}
