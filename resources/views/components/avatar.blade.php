@props(['user', 'taille' => 40])

@if ($user?->photo)
    <img src="{{ $user->photoUrl() }}" alt="" width="{{ $taille }}" height="{{ $taille }}"
         class="rounded-circle object-fit-cover">
@else
    <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-secondary-subtle fw-bold"
          style="width: {{ $taille }}px; height: {{ $taille }}px;">
        {{ mb_strtoupper(mb_substr($user?->name ?? '?', 0, 1)) }}
    </span>
@endif