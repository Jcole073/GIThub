<x-gith-page title="Saisie des notes" css="notes">
    <main class="annonces-page">
        <a href="{{ route('evenements.show', $evenement) }}" class="btn btn-sm btn-outline-secondary mb-3">
            <i class="fa-solid fa-arrow-left"></i> Retour à l'événement
        </a>

        <h1 class="h3">Saisie des notes</h1>
        <p class="text-muted">{{ $evenement->titre }} · {{ $evenement->date->format('d/m/Y') }}</p>

        @if ($errors->any())
            <div class="alert alert-danger">Certaines notes sont invalides : corrige les champs en rouge.</div>
        @endif
            @if ($evenement->estPublie())
    <span class="badge text-bg-success">Publié le {{ $evenement->publie_le->format('d/m/Y à H:i') }}</span>
@else
    <form action="{{ route('evenements.publier', $evenement) }}" method="post"
          onsubmit="return confirm('Publier les notes ? Les élèves les verront et le poids de l’événement sera verrouillé.')">
        @csrf
        <button type="submit" class="btn btn-success">
            <i class="fa-solid fa-bullhorn"></i> Publier les notes
        </button>
    </form>
@endif
        <form action="{{ route('evenements.notes.update', $evenement) }}" method="post"
              onsubmit="this.querySelector('button[type=submit]').disabled = true">
            @csrf
            @method('PUT')

            <div class="card annonce-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Matricule</th>
                                <th>Élève</th>
                                <th style="width: 150px">Note /20</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($eleves as $eleve)
                                <tr>
                                    <td>{{ $eleve->matricule }}</td>
                                    <td>{{ mb_strtoupper($eleve->surname) }} {{ $eleve->name }}</td>
                                    <td>
                                        <input type="number" name="notes[{{ $eleve->id }}]"
                                               value="{{ old('notes.' . $eleve->id, $notes[$eleve->id] ?? '') }}"
                                               min="0" max="20" step="0.01" inputmode="decimal"
                                               class="form-control @error('notes.' . $eleve->id) is-invalid @enderror"
                                               aria-label="Note de {{ $eleve->surname }} {{ $eleve->name }}">
                                        @error('notes.' . $eleve->id)
                                            <div class="invalid-feedback">Entre 0 et 20, 2 décimales maximum.</div>
                                        @enderror
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Aucun élève inscrit.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                    <small class="text-muted">Laisse une case vide si l'élève n'est pas encore noté.</small>
                    <div class="d-flex gap-2">
                        <a href="{{ route('evenements.show', $evenement) }}" class="btn btn-outline-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                        </button>
                    </div>
                </div>
            </div>
        </form>

        @if ($evenement->estPublie())
    <div class="alert alert-warning">
        Cet événement est publié le {{ $evenement->publie_le->format('d/m/Y à H:i') }}.
        Toute correction est enregistrée dans le journal et visible immédiatement par les élèves.
    </div>
@else
    @if ($manquantes > 0)
        <div class="alert alert-info">
            {{ $manquantes }} élève(s) sans note. Pour une absence, saisis <strong>0</strong> :
            une case vide laisse l'élève sans résultat final.
        </div>
    @endif

    <form action="{{ route('evenements.publier', $evenement) }}" method="post"
          onsubmit="return confirm('Publier les notes ? {{ $manquantes }} élève(s) n’ont pas de note. Le poids de l’événement sera verrouillé.')">
        @csrf
        <button type="submit" class="btn btn-success">
            <i class="fa-solid fa-bullhorn"></i> Publier les notes
        </button>
    </form>
@endif
    </main>
</x-gith-page>