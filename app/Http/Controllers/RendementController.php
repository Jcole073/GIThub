<?php

namespace App\Http\Controllers;

use App\Models\Rendement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class RendementController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Rendement::class);

        $requete = Rendement::with('user')->latest();

        // viewAny autorise la page, mais ne filtre pas : on filtre ici
        if (! $request->user()->estRespo()) {
            $requete->where('user_id', $request->user()->id);
        }

        $rendements = $requete->paginate(15);

        return view('rendements.index', compact('rendements'));
    }

    public function show(Rendement $rendement)
    {
        Gate::authorize('view', $rendement);

        return view('rendements.show', compact('rendement'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Rendement::class);

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'user_id' => ['required', Rule::exists('users', 'id')->where('statut', 'user')],
        ]);

        $rendement = new Rendement(['titre' => $validated['titre']]);
        $rendement->user_id = $validated['user_id'];
        $rendement->save();

        return redirect()->route('rendements.show', $rendement)
            ->with('status', 'Rendement enregistré.');
    }

    public function update(Request $request, Rendement $rendement)
    {
        Gate::authorize('update', $rendement);

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
        ]);

        $rendement->update($validated);

        return redirect()->route('rendements.show', $rendement)
            ->with('status', 'Rendement modifié.');
    }

    public function destroy(Rendement $rendement)
    {
        Gate::authorize('delete', $rendement);

        $rendement->delete();

        return redirect()->route('rendements.index')
            ->with('status', 'Rendement supprimé.');
    }
}
