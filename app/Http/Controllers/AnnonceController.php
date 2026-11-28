<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Services\AttachmentUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class AnnonceController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Annonce::class);

        $annonces = Annonce::with('attachments')->latest()->paginate(10);

        return view('annonces.index', compact('annonces'));
    }

    public function create()
    {
        Gate::authorize('create', Annonce::class);

        return view('annonces.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Annonce::class);

        // Contrôle du droit AVANT toute écriture (base ou disque)
        $respo = $request->user()->respo;
        abort_if($respo === null, 403);

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            ...AttachmentUploader::rules(),
        ]);

        $annonce = new Annonce(Arr::except($validated, ['files', 'remove_attachments']));
        $annonce->respo_id = $respo->id;      // décidé par le serveur, jamais par le formulaire
        $annonce->save();                     // l'annonce a un id à partir d'ici

        app(AttachmentUploader::class)->sync($request, $annonce);

        return redirect()->route('annonces.show', $annonce)
            ->with('status', 'Annonce publiée.');
    }

    public function show(Annonce $annonce)
    {
        Gate::authorize('view', $annonce);

        $annonce->load('attachments');

        return view('annonces.show', compact('annonce'));
    }

    public function edit(Annonce $annonce)
    {
        Gate::authorize('update', $annonce);

        $annonce->load('attachments');

        return view('annonces.edit', compact('annonce'));
    }

    public function update(Request $request, Annonce $annonce)
    {
        Gate::authorize('update', $annonce);

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            ...AttachmentUploader::rules(),
        ]);

        $uploader = app(AttachmentUploader::class);

        if ($uploader->exceedsLimit($request, $annonce)) {
            return back()->withInput()
                ->withErrors(['files' => 'Maximum 5 pièces jointes au total.']);
        }

        $annonce->update(Arr::except($validated, ['files', 'remove_attachments']));
        $uploader->sync($request, $annonce);

        return redirect()->route('annonces.show', $annonce)
            ->with('status', 'Annonce modifiée.');
    }

    public function destroy(Annonce $annonce)
    {
        Gate::authorize('delete', $annonce);

        $annonce->delete();   // le trait HasAttachments efface aussi les fichiers

        return redirect()->route('annonces.index')
            ->with('status', 'Annonce supprimée.');
    }
}
