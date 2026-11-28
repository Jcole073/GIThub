<x-gith-page title="Mes notes" css="notes">
    <main class="annonces-page">
        <h1 class="h2 mb-4">Mes notes</h1>

        <div class="card annonce-card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <span class="text-muted">Moyenne générale</span>
                <span class="h3 mb-0">
                    @if ($moyenne !== null)
                        {{ $bulletin['moyenne'] !== null ? number_format(\App\Services\MoyenneService::tronque($bulletin['moyenne']), 2, ',', ' ') : '—' }}
                    @else
                        —
                    @endif
                </span>
            </div>
        </div>

        <div class="card annonce-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Événement</th>
                            <th>Date</th>
                            <th class="text-end">Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($notes as $note)
                            <tr>
                                <td>
                                    <a href="{{ route('evenements.show', $note->evenement) }}">{{ $note->evenement->titre }}</a>
                                </td>
                                <td>{{ $note->evenement->date->format('d/m/Y') }}</td>
                                <td class="text-end fw-bold">
                                    {{ number_format((float) $note->note, 2, ',', ' ') }} / 20
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    Aucune note publiée pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</x-gith-page>