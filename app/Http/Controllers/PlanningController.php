<?php

namespace App\Http\Controllers;

use App\Models\Planning;
use App\Services\AttachmentUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PlanningController extends Controller
{
    private const MAX_FICHIERS = 3;

    // Plus strict que les règles communes : PDF et images seulement, jamais de SVG
    private function regles(bool $creation): array
    {
        return [
            'titre' => ['required', 'string', 'max:150'],
            'semestre' => ['required', 'integer', 'between:1,10'],
            'files' => [$creation ? 'required' : 'nullable', 'array', 'max:'.self::MAX_FICHIERS],
            'files.*' => ['file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,webp'],
            'remove_attachments' => ['nullable', 'array'],
            'remove_attachments.*' => ['integer'],
        ];
    }

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Planning::class);

        $peutGerer = $request->user()->can('create', Planning::class);

        // Un élève ne voit que les emplois du temps publiés
        $plannings = Planning::with('attachments')
            ->when(! $peutGerer, fn ($q) => $q->whereNotNull('publie_le'))
            ->orderByDesc('publie_le')
            ->orderByDesc('created_at')
            ->get();

        $publies = $plannings->filter(fn ($p) => $p->estPublie())->values();
        $brouillons = $plannings->reject(fn ($p) => $p->estPublie())->values();
        $courant = $publies->first();
        $archives = $publies->slice(1)->values();

        return view('plannings.index', compact('courant', 'archives', 'brouillons', 'peutGerer'));
    }

    public function create()
    {
        Gate::authorize('create', Planning::class);

        return view('plannings.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Planning::class);

        $validated = $request->validate($this->regles(true));

        $planning = Planning::create([
            'titre' => $validated['titre'],
            'semestre' => $validated['semestre'],
        ]);

        // Après create() : le planning a un id, il peut posséder des fichiers
        app(AttachmentUploader::class)->sync($request, $planning);

        return redirect()->route('plannings.index')
            ->with('status', 'Brouillon enregistré. Publie-le pour que les élèves le voient.');
    }

    public function edit(Planning $planning)
    {
        Gate::authorize('update', $planning);

        $planning->load('attachments');

        return view('plannings.edit', compact('planning'));
    }

    public function update(Request $request, Planning $planning)
    {
        Gate::authorize('update', $planning);

        $validated = $request->validate($this->regles(false));

        // Un emploi du temps garde entre 1 et 3 fichiers, retraits et ajouts compris
        $retires = $request->input('remove_attachments', []);
        $restants = $planning->attachments()->whereNotIn('id', $retires)->count();
        $total = $restants + count($request->file('files', []));

        if ($total < 1 || $total > self::MAX_FICHIERS) {
            return back()->withInput()->withErrors([
                'files' => 'Un emploi du temps doit avoir entre 1 et '.self::MAX_FICHIERS.' fichiers.',
            ]);
        }

        $planning->update([
            'titre' => $validated['titre'],
            'semestre' => $validated['semestre'],
        ]);

        app(AttachmentUploader::class)->sync($request, $planning);

        return redirect()->route('plannings.index')
            ->with('status', 'Emploi du temps modifié.');
    }

    public function publier(Planning $planning)
    {
        Gate::authorize('update', $planning);

        if ($planning->attachments()->doesntExist()) {
            return back()->withErrors(['publication' => 'Ajoute au moins un fichier avant de publier.']);
        }

        if (! $planning->estPublie()) {
            $planning->forceFill(['publie_le' => now()])->save();   // décidé par le serveur
        }

        return back()->with('status', 'Emploi du temps publié : les élèves peuvent le consulter.');
    }

    public function destroy(Planning $planning)
    {
        Gate::authorize('delete', $planning);

        $planning->delete();   // le trait HasAttachments efface aussi les fichiers

        return redirect()->route('plannings.index')
            ->with('status', 'Emploi du temps supprimé.');
    }
}
