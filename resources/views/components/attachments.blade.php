@props(['model', 'deletable' => true, 'size' => 'sm'])

@php
    $canEdit = $deletable && auth()->user()?->can('update', $model);
    $images  = $model->attachments->filter(fn ($a) => $a->isImage());
    $files   = $model->attachments->reject(fn ($a) => $a->isImage());
    $large   = $size === 'lg';
@endphp

@if ($model->attachments->isNotEmpty())
    <div class="mt-3">
        {{-- Images --}}
        @if ($images->isNotEmpty())
            <div class="d-flex flex-wrap gap-2 mb-2">
                @foreach ($images as $a)
                    <div class="d-inline-flex flex-column align-items-start">
                        <a href="{{ route('attachments.show', $a) }}" target="_blank" rel="noopener">
                            <img src="{{ route('attachments.show', $a) }}"
                                 alt="{{ $a->original_name }}" loading="lazy" class="rounded"
                                 style="{{ $large
                                     ? 'max-width:100%;max-height:420px;object-fit:contain;'
                                     : 'width:120px;height:120px;object-fit:cover;' }}">
                        </a>
                        @if ($canEdit)
                            <form action="{{ route('attachments.destroy', $a) }}" method="post"
                                  onsubmit="return confirm('Supprimer cette image ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-link text-danger p-0">Retirer</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Autres fichiers --}}
        @if ($files->isNotEmpty())
            <div class="d-flex flex-wrap gap-2">
                @foreach ($files as $a)
                    <div class="d-inline-flex align-items-center gap-1">
                        <a href="{{ route('attachments.show', $a) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fa-solid fa-paperclip"></i> {{ $a->original_name }}
                            <span class="text-muted">({{ number_format($a->size / 1024, 0) }} Ko)</span>
                        </a>
                        @if ($canEdit)
                            <form action="{{ route('attachments.destroy', $a) }}" method="post"
                                  onsubmit="return confirm('Supprimer ce fichier ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"
                                        aria-label="Supprimer {{ $a->original_name }}">&times;</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endif