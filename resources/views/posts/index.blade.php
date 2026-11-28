<x-gith-page title="Discussion" css="post">
    <main class="annonces-page">
        <h1 class="h2 mb-4">Discussion</h1>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $erreur) <li>{{ $erreur }}</li> @endforeach
                </ul>
            </div>
        @endif

        {{-- Publier directement depuis la liste --}}
        <form action="{{ route('posts.store') }}" enctype="multipart/form-data"  method="post" class="card annonce-card mb-4"
              onsubmit="this.querySelector('button[type=submit]').disabled = true">
            @csrf
            <div class="card-body">
                <div>
                    <input type="text" name="title" value="{{ old('title') }}" required maxlength="150"
                           class="form-control @error('title') is-invalid @enderror"
                           placeholder="Titre du message">
                </div>
                 <x-attachment-input />
                <textarea name="body" rows="3" maxlength="3000" required
                          class="form-control @error('body') is-invalid @enderror"
                          placeholder="Partage quelque chose avec la promotion...">{{ old('body') }}</textarea>
                <div class="d-flex justify-content-end mt-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-paper-plane"></i> Publier
                    </button>
                </div>
            </div>
        </form>

       @forelse ($posts as $post)
    <article class="card annonce-card mb-3">
        <div class="card-body">
            <div class="d-flex align-items-center gap-2 mb-2">
                <x-avatar :user="$post->user" :taille="40" />
                <div>
                    <div class="fw-semibold">
                        {{ $post->user ? $post->user->name . ' ' . $post->user->surname : 'Compte supprimé' }}
                    </div>
                    <div class="text-muted small" title="{{ $post->created_at->format('d/m/Y H:i') }}">
                        {{ $post->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>

            <div class="post-title mb-3">{{ \Illuminate\Support\Str::limit($post->title, 400) }}</div>
            <div class="annonce-description mb-3">{{ \Illuminate\Support\Str::limit($post->body, 400) }}</div>

            {{-- Images et fichiers du post --}}
          <x-attachments :model="$post" :deletable="false" /> 

            <div class="mt-3 d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-regular fa-comment"></i> {{ $post->comments_count }} commentaire(s)
                </a>

                <x-reaction-buttons :route="route('posts.reaction', $post)"
                    :likes="$post->likes_count"
                    :dislikes="$post->dislikes_count"
                    :mine="$post->my_reaction" />
            </div>
        </div>
    </article>
@empty
    <div class="alert alert-info">Personne n'a encore écrit. Lance la discussion !</div>
@endforelse
        <div class="mt-4">
            {{ $posts->links('pagination::bootstrap-5') }}
        </div>
    </main>
</x-gith-page>