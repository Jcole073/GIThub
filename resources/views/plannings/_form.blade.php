<div>
    <label for="titre" class="form-label">Titre</label>
    <input type="text" name="titre" id="titre" required maxlength="150"
           value="{{ old('titre', $planning->titre ?? 'Emploi du temps') }}"
           class="form-control @error('titre') is-invalid @enderror">
    @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div>
    <label for="semestre" class="form-label">Semestre</label>
    <select name="semestre" id="semestre" required
            class="form-select @error('semestre') is-invalid @enderror">
        @for ($s = 1; $s <= 10; $s++)
            <option value="{{ $s }}" @selected(old('semestre', $planning->semestre ?? 5) == $s)>
                Semestre {{ $s }}
            </option>
        @endfor
    </select>
    @error('semestre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

{{-- Fichiers déjà envoyés : seulement à la modification --}}
@isset($planning)
    <x-attachment-edit-list :model="$planning" />
@endisset

<div>
    <label for="files" class="form-label">
        <i class="fa-solid fa-paperclip"></i> PDF ou image
        <span class="text-muted fw-normal">(3 fichiers max, 10 Mo chacun)</span>
    </label>
    <input type="file" name="files[]" id="files" multiple
           accept=".pdf,.jpg,.jpeg,.png,.webp"
           class="form-control @if ($errors->has('files') || $errors->has('files.*')) is-invalid @endif">
    @error('files') <div class="text-danger small">{{ $message }}</div> @enderror
    @foreach (collect($errors->get('files.*'))->flatten()->unique() as $message)
        <div class="text-danger small">{{ $message }}</div>
    @endforeach
</div>