@props(['route', 'likes' => 0, 'dislikes' => 0, 'mine' => 0])

@php $mine = (int) $mine; @endphp

<div class="d-inline-flex gap-2">
    <form action="{{ $route }}" method="post" onsubmit="this.querySelector('button').disabled = true">
        @csrf
        <input type="hidden" name="value" value="1">
        <button type="submit" title="J'aime" aria-pressed="{{ $mine === 1 ? 'true' : 'false' }}"
                class="btn btn-sm {{ $mine === 1 ? 'btn-primary' : 'btn-outline-secondary' }}">
            <i class="fa-{{ $mine === 1 ? 'solid' : 'regular' }} fa-thumbs-up"></i> {{ $likes }}
        </button>
    </form>

    <form action="{{ $route }}" method="post" onsubmit="this.querySelector('button').disabled = true">
        @csrf
        <input type="hidden" name="value" value="-1">
        <button type="submit" title="Je n'aime pas" aria-pressed="{{ $mine === -1 ? 'true' : 'false' }}"
                class="btn btn-sm {{ $mine === -1 ? 'btn-danger' : 'btn-outline-secondary' }}">
            <i class="fa-{{ $mine === -1 ? 'solid' : 'regular' }} fa-thumbs-down"></i> {{ $dislikes }}
        </button>
    </form>
</div>