<x-gith-page title="Discussion" css="post">
    <main class="annonces-page">
        <a href="{{ route('posts.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left"></i> Retour à la discussion
        </a>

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

        {{-- Le message --}}
      {{-- Le message --}}
<article class="card annonce-card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-3">
            <x-avatar :user="$post->user" :taille="48" />
            <div>
                <div class="fw-semibold">
                    {{ $post->user ? $post->user->name . ' ' . $post->user->surname : 'Compte supprimé' }}
                </div>
                <div class="text-muted small">
                    {{ $post->created_at->format('d/m/Y à H:i') }}
                    @if ($post->updated_at->gt($post->created_at)) · modifié @endif
                </div>
            </div>
        </div>

        <div class="post-title mb-2">{{ $post->title }}</div>
        <div class="annonce-description">{{ $post->body }}</div>

        {{-- Images et fichiers du post --}}
        <x-attachments :model="$post" size="lg" />
    </div>

    <div class="card-footer bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2">
        <x-reaction-buttons :route="route('posts.reaction', $post)"
            :likes="$post->likes_count"
            :dislikes="$post->dislikes_count"
            :mine="$post->my_reaction" />

        <div class="d-flex gap-2">
            @can('update', $post)
                <a href="{{ route('posts.edit', $post) }}" class="btn btn-primary">
                    <i class="fa-solid fa-pen"></i> Modifier
                </a>
            @endcan
            @can('delete', $post)
                <form action="{{ route('posts.destroy', $post) }}" method="post"
                      onsubmit="return confirm('Supprimer ce message et ses commentaires ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fa-solid fa-trash"></i> Supprimer
                    </button>
                </form>
            @endcan
        </div>
    </div>
</article>
        {{-- Les commentaires --}}
        <h2 class="h5 mb-3">{{ $comments->count() }} commentaire(s)</h2>

        @foreach ($comments as $comment)
            <div class="card annonce-card mb-2">
                <div class="card-body py-3">
                    <div class="d-flex align-items-start gap-2">
                        <x-avatar :user="$comment->user" :taille="32" />
                        <div class="flex-grow-1">
                            <div class="small">
                                <span class="fw-semibold">
                                    {{ $comment->user ? $comment->user->name . ' ' . $comment->user->surname : 'Compte supprimé' }}
                                </span>
                                <span class="text-muted">· {{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="annonce-description">{{ $comment->body }}</div>
                             <x-reaction-buttons :route="route('comments.reaction', $comment)"
        :likes="$comment->likes_count"
        :dislikes="$comment->dislikes_count"
        :mine="$comment->my_reaction" />
                            <div class="d-flex gap-3 align-items-center mt-1">
                                @can('update', $comment)
                                    {{-- <details> ouvre le formulaire sans aucun JavaScript --}}
                                    <details class="flex-grow-1">
                                        <summary class="small text-muted"><button class="btn btn-primary"><i class="fa-solid fa-pen"></i></button></summary>
                                        <form action="{{ route('comments.update', $comment) }}" method="post" class="mt-2">
                                            @csrf
                                            @method('PUT')
                                            <textarea name="body" rows="2" maxlength="1000" required
                                                      class="form-control mb-2">{{ $comment->body }}</textarea>
                                            <button type="submit" class="btn btn-sm btn-primary">Enregistrer</button>
                                        </form>
                                    </details>
                                @endcan

                                @can('delete', $comment)
                                    <form action="{{ route('comments.destroy', $comment) }}" method="post"
                                          onsubmit="return confirm('Supprimer ce commentaire ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger ">Supprimer</button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Écrire un commentaire --}}
        <form action="{{ route('posts.comments.store', $post) }}" method="post" class="card annonce-card mt-4"
              onsubmit="this.querySelector('button[type=submit]').disabled = true">
            @csrf
            <div class="card-body">
                <textarea name="body" rows="2" maxlength="1000" required class="form-control"
                          placeholder="Écrire un commentaire...">{{ old('body') }}</textarea>
                <div class="d-flex justify-content-end mt-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-paper-plane"></i> Commenter
                    </button>
                </div>
            </div>
        </form>
    </main>
</x-gith-page>