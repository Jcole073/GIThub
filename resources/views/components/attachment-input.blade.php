@props(['name' => 'files'])

<div class="mb-3" data-file-input>
    <label class="form-label small fw-semibold">
        <i class="fa-solid fa-paperclip"></i> Pièces jointes
        <span class="text-muted fw-normal">(5 max, 10 Mo chacune)</span>
    </label>

    <input type="file" name="{{ $name }}[]" multiple
           accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt"
           class="form-control @if ($errors->has($name) || $errors->has($name.'.*')) is-invalid @endif">

    <ul class="list-unstyled small text-muted mt-2 mb-0" data-file-list></ul>

    @error($name) <div class="text-danger small">{{ $message }}</div> @enderror
    @foreach (collect($errors->get($name.'.*'))->flatten()->unique() as $message)
        <div class="text-danger small">{{ $message }}</div>
    @endforeach
</div>

@once
<script>
document.addEventListener('change', (e) => {
    const input = e.target.closest('[data-file-input] input[type=file]');
    if (!input) return;

    const list  = input.closest('[data-file-input]').querySelector('[data-file-list]');
    const files = [...input.files];
    list.replaceChildren();

    const tooMany = files.length > 5;
    const tooBig  = files.some(f => f.size > 10 * 1024 * 1024);
    if (tooMany || tooBig) {
        input.value = '';
        const li = document.createElement('li');
        li.className = 'text-danger';
        li.textContent = tooMany ? '5 fichiers maximum.' : 'Un fichier dépasse 10 Mo.';
        list.append(li);
        return;
    }
    files.forEach(f => {
        const li = document.createElement('li');
        li.textContent = f.name + ' (' + Math.round(f.size / 1024) + ' Ko)';  // textContent, jamais innerHTML
        list.append(li);
    });
});
</script>
@endonce