<x-gith-page title="Annonces" css="annonces">
    <main class="annonces-page">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 mb-0">Annonces</h1>

            {{-- Affichage seulement : la protection réelle est le Gate::authorize du contrôleur --}}
            @can('create', \App\Models\Annonce::class)
                <a href="{{ route('annonces.create') }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Publier
                </a>
            @endcan
        </div>

        {{-- Message envoyé par le contrôleur (->with('status', ...)) --}}
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @forelse ($annonces as $annonce)
            <article class="card annonce-card mb-3">
                <div class="card-body">
                    <h2 class="h5 card-title">{{ $annonce->titre }}</h2>
                    <p class="text-muted small mb-2">
                        <i class="fa-regular fa-calendar"></i>
                        {{ $annonce->created_at->format('d/m/Y') }}
                    </p>
                    <p class="card-text">{{ \Illuminate\Support\Str::limit($annonce->contenu, 200) }}</p>
                    <a href="{{ route('annonces.show', $annonce) }}" class="btn btn-sm btn-outline-secondary">
                        Lire la suite
                    </a>
                </div>
            </article>
        @empty
       <div style="display: flex; align-items: center; justify-content: center; flex-direction:column; gap:2vh;">
         <div style="height:40vh; width:40vh;"><img src="{{asset("images/empty.gif")}}" alt="empty" style="width: 100%;height:100%; object-fit:cover;border-radius:2vh;">

        </div>
            <div class="alert alert-info">Aucune annonce pour le moment.</div>
       </div>
        @endforelse

        {{-- Pagination (10 annonces par page, comme dans le contrôleur) --}}
        <div class="mt-4">
            {{ $annonces->links('pagination::bootstrap-5') }}
        </div>
    </main>

</x-gith-page>
