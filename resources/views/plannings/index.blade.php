<x-gith-page title="Emploi du temps" css="annonces">
    <main class="annonces-page">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 mb-0">Emploi du temps</h1>
            @if ($peutGerer)
                <a href="{{ route('plannings.create') }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Ajouter
                </a>
            @endif
        </div>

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

        {{-- Brouillons : visibles du responsable seulement --}}
        @if ($peutGerer && $brouillons->isNotEmpty())
            <h2 class="h5 mb-3">Brouillons</h2>
            @foreach ($brouillons as $planning)
                @include('plannings._carte', ['planning' => $planning])
            @endforeach
        @endif

        {{-- Version actuelle --}}
        @if ($courant)
            @include('plannings._carte', ['planning' => $courant])
        @else
            <div class="alert alert-info">Aucun emploi du temps n’est publié pour le moment.</div>
        @endif

        {{-- Anciennes versions --}}
        @if ($archives->isNotEmpty())
            <h2 class="h5 mt-4 mb-2">Versions précédentes</h2>
            <ul class="list-unstyled">
                @foreach ($archives as $p)
                    <li class="border-top py-2">
                        <div class="fw-semibold">
                            {{ $p->titre }}
                            <span class="text-muted small fw-normal">· publié le {{ $p->publie_le->format('d/m/Y') }}</span>
                        </div>
                        @foreach ($p->attachments as $a)
                            <a href="{{ route('attachments.show', $a) }}" target="_blank" rel="noopener"
                               class="small me-3">
                                <i class="fa-solid fa-paperclip"></i> {{ $a->original_name }}
                            </a>
                        @endforeach
                        @can('update', $p)
                            <a href="{{ route('plannings.edit', $p) }}" class="small">Modifier</a>
                        @endcan
                    </li>
                @endforeach
            </ul>
        @endif
    </main>
</x-gith-page>