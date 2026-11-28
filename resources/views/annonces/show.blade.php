<x-gith-page :title="$annonce->titre" css="annonces">
    <main class="annonces-page">
        <a href="{{ route('annonces.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left"></i> Retour aux annonces
        </a>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <article class="card annonce-card">
            <div class="card-body">
                <h1 class="h3 card-title">{{ $annonce->titre }}</h1>

                <p class="text-muted small mb-4">
                    <i class="fa-regular fa-calendar"></i>
                    Publiée le {{ $annonce->created_at->format('d/m/Y à H:i') }}

                    {{-- Auteur : s'affiche seulement si la relation Annonce::respo() existe --}}
                    @if ($annonce->respo)
                        · par {{ $annonce->respo->user->name }}
                    @endif
                    @if ($annonce->updated_at->gt($annonce->created_at))
    <span class="text-muted fst-italic"
          title="Modifié {{ $annonce->updated_at->diffForHumans() }}">· modifié</span>
@endif
                </p>

                {{-- white-space: pre-line (voir CSS) conserve les retours à la ligne sans risque --}}
                <div class="annonce-description">{{ $annonce->description }}</div>

<x-attachments :model="$annonce" size="lg" />
            </div>
            <x-attachments :model="$annonce" :deletable="false" />

            {{-- Boutons réservés au responsable (affichage seulement : le contrôleur protège réellement) --}}
           @canany(['update', 'delete'], $annonce)
    <div class="d-flex gap-2">
        @can('update', $annonce)
            <a href="{{ route('annonces.edit', $annonce) }}" class="btn btn-primary">
                <i class="fa-solid fa-pen"></i> Modifier
            </a>
        @endcan
        @can('delete', $annonce)
            <form action="{{ route('annonces.destroy', $annonce) }}" method="post"
                  onsubmit="return confirm('Supprimer cette annonce ?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fa-solid fa-trash"></i> Supprimer
                </button>
            </form>
        @endcan
    </div>
@endcanany
        </article>
    </main>

</x-gith-page>
