@props(['model'])

@if ($model->attachments->isNotEmpty())
    <div class="mb-3">
        <div class="form-label small fw-semibold">Fichiers actuels</div>
        @foreach ($model->attachments as $a)
            <div class="form-check">
                <input class="form-check-input" type="checkbox"
                       name="remove_attachments[]" value="{{ $a->id }}" id="rm-{{ $a->id }}">
                <label class="form-check-label" for="rm-{{ $a->id }}">
                    <i class="fa-solid fa-paperclip"></i> {{ $a->original_name }}
                    <span class="text-muted small">cocher pour supprimer</span>
                </label>
            </div>
        @endforeach
    </div>
@endif