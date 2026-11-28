<x-gith-page title="Evenements" css="Evenements">
    <main class="annonces-page">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 mb-0">Événements</h1>

            @can('create', \App\Models\Evenement::class)
                <a href="{{ route('evenements.create') }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Créer
                </a>
            @endcan
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @forelse ($evenements as $evenement)
            @php $aVenir = $evenement->date->isToday() || $evenement->date->isFuture(); @endphp

            <article class="card annonce-card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h2 class="h5 card-title">{{ $evenement->titre }}</h2>
                        <span class="badge {{ $aVenir ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $aVenir ? 'À venir' : 'Passé' }}
                        </span>
                    </div>
                    @if ($evenement->ecu)
    <span class="badge text-bg-light border">
        {{ $evenement->ecu->ue->code }} · {{ $evenement->ecu->intitule }}
    </span>
@else
    <span class="badge text-bg-warning">Matière non définie</span>
@endif
                    <p class="text-muted small mb-2">
                        <i class="fa-regular fa-calendar"></i> {{ $evenement->date->format('d/m/Y') }}
                        @if ($evenement->respo?->user)
                            · organisé par {{ $evenement->respo->user->name }}
                        @endif
                    </p>
                    <x-attachments :model="$evenement" :deletable="false" />
                    <p class="card-text">{{ \Illuminate\Support\Str::limit($evenement->description, 200) }}</p>
                    <a href="{{ route('evenements.show', $evenement) }}" class="btn btn-sm btn-outline-secondary">
                        Voir le détail
                    </a>
                </div>
            </article>
            
        @empty
            <div class="alert alert-info">Aucun événement pour le moment.</div>
        @endforelse

        <div class="mt-4">
            {{ $evenements->links('pagination::bootstrap-5') }}
        </div>
    </main>
</x-gith-page>