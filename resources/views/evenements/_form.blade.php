@php $e = $evenement ?? null; @endphp

@if ($errors->any())
    <div class="alert alert-danger mb-0">
        <ul class="mb-0">
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div>
    <label for="titre" class="form-label">Titre</label>
    <input type="text" name="titre" id="titre" value="{{ old('titre', $e?->titre) }}"
           required maxlength="150" class="form-control @error('titre') is-invalid @enderror">
    @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>


<div>
    <label for="date" class="form-label">Date</label>
    <input type="date" name="date" id="date" value="{{ old('date', $e?->date?->format('Y-m-d')) }}"
           required class="form-control @error('date') is-invalid @enderror">
    @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div>
    <label for="ecu_id" class="form-label">Matière (ECU)</label>
    <select name="ecu_id" id="ecu_id" required
            class="form-select @error('ecu_id') is-invalid @enderror">
        <option value="">Choisir une matière…</option>
        @foreach ($ues as $ue)
            <optgroup label="{{ $ue->code }} · {{ $ue->intitule }} ({{ $ue->credits }} crédits)">
                @foreach ($ue->ecus as $ecu)
                    <option value="{{ $ecu->id }}"
                        @selected(old('ecu_id', $evenement->ecu_id ?? null) == $ecu->id)>
                        {{ $ecu->intitule }}
                    </option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    @error('ecu_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div>
    <label for="pourcentage" class="form-label">Poids dans la note de la matière (%)</label>
    <input type="number" name="pourcentage" id="pourcentage" step="0.01" min="0.01" max="100" required
           value="{{ old('pourcentage', $evenement->pourcentage ?? '') }}"
           class="form-control @error('pourcentage') is-invalid @enderror">
    @error('pourcentage') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">Le total des événements d’une même matière ne peut pas dépasser 100 %.</div>
</div>
<x-attachment-input />
<div>
    <label for="description" class="form-label">Description</label>
    <textarea name="description" id="description" rows="6" required maxlength="5000"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $e?->description) }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>