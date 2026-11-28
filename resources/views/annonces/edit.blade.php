<x-gith-page title="Modifier l'annonce" css="annonces">
    <main class="annonces-page">
        <h1 class="h2 mb-4">Modifier l'annonce</h1>

        {{-- Toutes les erreurs de validation, même celles d'un champ absent du formulaire --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $erreur)
                        <li>{{ $erreur }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="card annonce-card" action="{{ route('annonces.update', $annonce) }}" enctype="multipart/form-data" method="post"
              onsubmit="this.querySelector('button[type=submit]').disabled = true">
            @csrf
            @method('PUT')

            <div class="card-body d-flex flex-column gap-3">
                <x-attachment-edit-list :model="$annonce" />

<x-attachment-input />
                <div>
                    <label for="titre" class="form-label">Titre</label>
                    <input type="text" name="titre" id="titre"
                           value="{{ old('titre', $annonce->titre) }}"
                           required maxlength="150"
                           class="form-control @error('titre') is-invalid @enderror">
                    @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="8" required maxlength="5000"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $annonce->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('annonces.show', $annonce) }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                    </button>
                </div>
            </div>
        </form>
    </main>

</x-gith-page>
