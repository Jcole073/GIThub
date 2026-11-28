<article class="card annonce-card mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
                <h2 class="h5 mb-1">{{ $planning->titre }}</h2>
                <div class="text-muted small">
                    Semestre {{ $planning->semestre }}
                    @if ($planning->estPublie())
                        · publié le {{ $planning->publie_le->format('d/m/Y à H:i') }}
                    @endif
                </div>
            </div>
            @if (! $planning->estPublie())
                <span class="badge text-bg-warning">Brouillon (invisible des élèves)</span>
            @endif
        </div>

        @foreach ($planning->attachments as $a)
            @if ($a->isImage())
                <a href="{{ route('attachments.show', $a) }}" target="_blank" rel="noopener" class="d-block mb-3">
                    <img src="{{ route('attachments.show', $a) }}"
                         alt="{{ $planning->titre }} : {{ $a->original_name }}"
                         loading="lazy" class="rounded w-100" style="height:auto">
                </a>
            @else
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3 p-3 border rounded">
                    <i class="fa-regular fa-file-pdf fa-lg"></i>
                    <div class="flex-grow-1" style="min-width:0">
                        <div class="fw-semibold text-break">{{ $a->original_name }}</div>
                        <div class="small text-muted">{{ number_format($a->size / 1024, 0) }} Ko</div>
                    </div>
                    <a class="btn btn-sm btn-primary" href="{{ route('attachments.show', $a) }}"
                       target="_blank" rel="noopener">Ouvrir</a>
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('attachments.show', $a) }}"
                       download="{{ $a->original_name }}">Télécharger</a>
                </div>
            @endif
        @endforeach

        @can('update', $planning)
            <div class="d-flex flex-wrap gap-2 mt-2">
                @unless ($planning->estPublie())
                    <form action="{{ route('plannings.publier', $planning) }}" method="post"
                          onsubmit="return confirm('Publier cet emploi du temps ? Les élèves pourront le consulter.')">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="fa-solid fa-bullhorn"></i> Publier
                        </button>
                    </form>
                @endunless

                <a href="{{ route('plannings.edit', $planning) }}" class="btn btn-primary">
                    <i class="fa-solid fa-pen"></i> Modifier
                </a>

                @can('delete', $planning)
                    <form action="{{ route('plannings.destroy', $planning) }}" method="post"
                          onsubmit="return confirm('Supprimer cet emploi du temps et ses fichiers ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fa-solid fa-trash"></i> Supprimer
                        </button>
                    </form>
                @endcan
            </div>
        @endcan
    </div>
</article>