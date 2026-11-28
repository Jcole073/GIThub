<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/reglog.css') }}">
    <title>Vérification de l'e-mail - GIThub</title>
</head>
<body>
    <h1 class="text-center top">Vérification</h1>

    <div class="auth-card">
        <p class="mb-0">
            Merci pour votre inscription ! Avant de continuer, merci de vérifier votre adresse e-mail
            en cliquant sur le lien que nous venons de vous envoyer à
            <strong>{{ auth()->user()->email }}</strong>.
            Si vous ne l'avez pas reçu, nous pouvons vous en renvoyer un.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success mb-0" role="status">
                Un nouveau lien de vérification a été envoyé à l'adresse e-mail fournie lors de l'inscription.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-gith w-100">Renvoyer l'e-mail de vérification</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link w-100">Se déconnecter</button>
        </form>
    </div>
</body>
</html>
