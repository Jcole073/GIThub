<x-gith-page title="Ajouter un emploi du temps" css="annonces">
    <main class="annonces-page">
        <h1 class="h2 mb-4">Ajouter un emploi du temps</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $erreur) <li>{{ $erreur }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form class="card annonce-card" action="{{ route('plannings.store') }}" method="post"
              enctype="multipart/form-data"
              onsubmit="this.querySelector('button[type=submit]').disabled = true">
            @csrf
            <div class="card-body d-flex flex-column gap-3">
                @include('plannings._form')

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('plannings.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-paper-plane"></i> Enregistrer
                    </button>
                </div>
            </div>
        </form>
    </main>
</x-gith-page>