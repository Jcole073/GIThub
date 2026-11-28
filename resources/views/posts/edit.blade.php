<x-gith-page title="Modifier le message">
    <main class="annonces-page">
        <h1 class="h2 mb-4">Modifier mon message</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $erreur) <li>{{ $erreur }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form class="card annonce-card" action="{{ route('posts.update', $post) }}"  enctype="multipart/form-data" method="post"
              onsubmit="this.querySelector('button[type=submit]').disabled = true">
            @csrf
            @method('PUT')
            <div class="card-body d-flex flex-column gap-3">
                <textarea name="body" rows="6" maxlength="3000" required
                          class="form-control @error('body') is-invalid @enderror">{{ old('body', $post->body) }}</textarea>
                     <x-attachment-edit-list :model="$post" />
    <x-attachment-input />
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('posts.show', $post) }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                    </button>
                </div>
            </div>
        </form>
    </main>
</x-gith-page>