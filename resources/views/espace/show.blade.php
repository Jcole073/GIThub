<x-gith-page title="Mon espace">
    <main class="annonces-page">
        <h1 class="h2 mb-4">Mon espace</h1>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        {{-- Profil --}}
        <section class="card annonce-card mb-4">
            <div class="card-body d-flex flex-wrap align-items-center gap-3">
                <x-avatar :user="$user" :taille="80" />

                <div class="flex-grow-1">
                    <h2 class="h4 mb-1">{{ mb_strtoupper($user->surname) }} {{ $user->name }}</h2>
                    <div class="text-muted">
                        @if ($user->matricule) <span class="me-3"><i class="fa-solid fa-id-card"></i> {{ $user->matricule }}</span> @endif
                        @if ($user->department) <span class="me-3"><i class="fa-solid fa-building-columns"></i> {{ $user->department }}</span> @endif
                    </div>
                    <div class="text-muted small mt-1">
                        <i class="fa-regular fa-envelope"></i> {{ $user->email }}
                        @if ($user->telephone) · <i class="fa-solid fa-phone"></i> {{ $user->telephone }} @endif
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-user-pen"></i> Modifier mon compte
                </a>
            </div>
        </section>

        {{-- Chiffres clés --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="card annonce-card h-100">
                    <div class="card-body text-center">
                        <div class="text-muted small">Moyenne générale</div>
                        <div class="display-6 fw-bold">
                            {{ $bulletin['moyenne'] !== null ? number_format(\App\Services\MoyenneService::tronque($bulletin['moyenne']), 2, ',', ' ') : '—' }}
                            <small class="fs-6 text-muted">/ 20</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card annonce-card h-100">
                    <div class="card-body text-center">
                        <div class="text-muted small">Notes publiées</div>
                        <div class="display-6 fw-bold">{{ $notes->count() }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card annonce-card h-100">
                    <div class="card-body text-center">
                        <div class="text-muted small">Meilleure note</div>
                        <div class="display-6 fw-bold">
                            {{ $meilleure !== null ? number_format((float) $meilleure, 2, ',', ' ') : '—' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mes notes --}}
        <section class="card annonce-card mb-4">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Mes notes</h2>
                <a href="{{ route('notes.index') }}" class="btn btn-sm btn-outline-secondary">Voir le détail</a>
            </div>

            <ul class="list-group list-group-flush">
                @forelse ($notes as $note)
                    @php
                        $valeur = (float) $note->note;
                        $pourcent = (int) round($valeur / 20 * 100);
                    @endphp
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('evenements.show', $note->evenement) }}">{{ $note->evenement->titre }}</a>
                            <strong>{{ number_format($valeur, 2, ',', ' ') }} / 20</strong>
                        </div>
                        <div class="text-muted small">{{ $note->evenement->date->format('d/m/Y') }}</div>
                        <div class="progress mt-2" style="height: 8px" role="progressbar"
                             aria-valuenow="{{ $pourcent }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar {{ $valeur >= 10 ? 'bg-success' : 'bg-danger' }}"
                                 style="width: {{ $pourcent }}%"></div>
                        </div>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted py-4">Aucune note publiée pour le moment.</li>
                @endforelse
            </ul>
        </section>
    @include('espace._bulletin')
        {{-- Prochains événements --}}
        <section class="card annonce-card mb-4">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Prochains événements</h2>
                <a href="{{ route('evenements.index') }}" class="btn btn-sm btn-outline-secondary">Tout voir</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($prochains as $evenement)
                    <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                        <a href="{{ route('evenements.show', $evenement) }}">{{ $evenement->titre }}</a>
                        <span class="badge text-bg-success">{{ $evenement->date->format('d/m/Y') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted py-3">Aucun événement à venir.</li>
                @endforelse
            </ul>
        </section>

        {{-- Rendements : la section disparaît tant qu'il n'y en a pas --}}
        @if ($rendements->isNotEmpty())
            <section class="card annonce-card mb-4">
                <div class="card-header bg-transparent">
                    <h2 class="h5 mb-0">Mes rendements</h2>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($rendements as $rendement)
                        <li class="list-group-item d-flex justify-content-between gap-2">
                            <a href="{{ route('rendements.show', $rendement) }}">{{ $rendement->titre }}</a>
                            <span class="text-muted small">{{ $rendement->created_at->format('d/m/Y') }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </main>
</x-gith-page>