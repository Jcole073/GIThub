<x-gith-page title="Créer un événement" css="Evenements">
    <main class="annonces-page">
        <h1 class="h2 mb-4">Créer un événement</h1>

        <form class="card annonce-card" action="{{ route('evenements.store') }}" enctype="multipart/form-data" method="post"
              onsubmit="this.querySelector('button[type=submit]').disabled = true">
            @csrf
            <div class="card-body d-flex flex-column gap-3">
                @include('evenements._form')

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('evenements.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-paper-plane"></i> Créer
                    </button>
                </div>
            </div>
        </form>
    </main>
</x-gith-page>