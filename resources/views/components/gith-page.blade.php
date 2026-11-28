@props(['title' => 'GIThub', 'css' => null])

@php
    // Liste des feuilles de style autorisées : nom court => fichier dans public/css/
    $feuilles = [
        'annonces'   => 'annonces.css',
        'Evenements' => 'evenement.css',
        'notes'      => 'notes.css',
        'post'       => 'post.css',
    ];
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('css/gith-theme.css') }}">

    {{-- CSS propre à la page, chargé après le thème commun pour le compléter. --}}
    @if ($css !== null && isset($feuilles[$css]))
        <link rel="stylesheet" href="{{ asset('css/' . $feuilles[$css]) }}">
    @endif

    <title>{{ $title }} - GIThub</title>
</head>
<body class="gith-shell">
    <x-banner></x-banner>
    <x-menu></x-menu>

    {{ $slot }}

    <script src="{{ asset('js/banner.js') }}" defer></script>
    <script src="{{ asset('js/ui-motion.js') }}" defer></script>
</body>
</html>
