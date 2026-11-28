<x-gith-page :title="$evenement->titre" css="Evenements">
    <main class="annonces-page">
        <a href="{{ route('evenements.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left"></i> Retour aux événements
        </a>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @php $aVenir = $evenement->date->isToday() || $evenement->date->isFuture(); @endphp
        <article class="card annonce-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <h1 class="h3 card-title">{{ $evenement->titre }}</h1>
                    <span class="badge {{ $aVenir ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ $aVenir ? 'À venir' : 'Passé' }}
                    </span>
                </div>

                <p class="text-muted small mb-4">
                    <i class="fa-regular fa-calendar"></i> {{ $evenement->date->format('d/m/Y') }}
                    @if ($evenement->respo?->user)
                        · organisé par {{ $evenement->respo->user->name }}
                    @endif
                    @if ($evenement->updated_at->gt($evenement->created_at))
    <span class="text-muted fst-italic"
          title="Modifié {{ $evenement->updated_at->diffForHumans() }}">· modifié</span>
@endif
                </p>

                <div class="annonce-description mb-4">{{ $evenement->description }}</div>

                <hr>

<x-attachments :model="$evenement" size="lg" />

                {{-- Responsable : avancement de la saisie. Élève : sa propre note, et personne d'autre --}}
                @can('create', \App\Models\Note::class)
                    <p class="mb-0">
                        <i class="fa-solid fa-list-check"></i> {{ $nbNotes }} note(s) saisie(s)
                    </p>
                @else
                    <p class="mb-0">
                        <i class="fa-solid fa-star"></i> Ma note :
                        @if ($maNote && $maNote->note !== null)
                            <strong>{{ number_format((float) $maNote->note, 2, ',', ' ') }} / 20</strong>
                        @else
                            <span class="text-muted">pas encore publiée</span>
                        @endif
                    </p>
                @endcan
            </div>

            @canany(['update', 'delete'], $evenement)
                <div class="card-footer bg-transparent d-flex flex-wrap justify-content-end gap-2">
                    @can('create', \App\Models\Note::class)
                        <a href="{{ route('evenements.notes.edit', $evenement) }}" class="btn btn-primary">
                            <i class="fa-solid fa-list-check"></i> Saisir les notes
                        </a>
                    @endcan

                    @can('update', $evenement)
                        <a href="{{ route('evenements.edit', $evenement) }}" class="btn btn-outline-primary">
                            <i class="fa-solid fa-pen"></i> Modifier
                        </a>
                    @endcan

                    @can('delete', $evenement)
                        <form action="{{ route('evenements.destroy', $evenement) }}" method="post"
                              onsubmit="return confirm('Supprimer cet événement ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fa-solid fa-trash"></i> Supprimer
                            </button>
                        </form>
                    @endcan
                </div>
            @endcanany
        </article>
    </main>
</x-gith-page>