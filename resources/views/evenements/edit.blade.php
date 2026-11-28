<x-gith-page title="Modifier l'événement" css="Evenements">
    <main class="annonces-page">
        <h1 class="h2 mb-4">Modifier l'événement</h1>

        <form class="card annonce-card" action="{{ route('evenements.update', $evenement) }}" enctype="multipart/form-data" method="post"
              onsubmit="this.querySelector('button[type=submit]').disabled = true">
            @csrf
            @method('PUT')
            <div class="card-body d-flex flex-column gap-3">
                @include('evenements._form')
<x-attachment-edit-list :model="$evenement" />

<x-attachment-input />

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('evenements.show', $evenement) }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                    </button>
                </div>
            </div>
        </form>
    </main>
</x-gith-page>