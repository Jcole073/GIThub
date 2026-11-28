<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
    <title>Contact - GIThub</title>
</head>
<body>
    <header class="about-header">
        <nav class="container d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="about-brand">GIThub</a>

            <ul class="about-nav">
                @auth
                    <li><a href="{{ route('annonces.index') }}">Annonces</a></li>
                @endauth
                <li><a href="{{ route('about') }}">À propos</a></li>
                <li><a href="{{ route('contact') }}" aria-current="page">Contact</a></li>
                @guest
                    <li><a href="{{ route('login') }}">Connexion</a></li>
                @endguest
            </ul>
        </nav>
    </header>

    <main class="contact-page container">
        <section class="contact-hero">
            <h1>Contactez-nous</h1>
            <p class="lead">
                Une question sur les annonces, les notes ou votre compte ?
                Écrivez-nous : votre message nous est envoyé par e-mail et nous vous répondrons
                à l'adresse que vous indiquez.
            </p>
        </section>

        <div class="contact-grid">
            <section>
                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif

                <form class="contact-card" method="post" action="{{ route('contact.send') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="nom">Nom complet</label>
                        <input type="text" name="nom" id="nom" value="{{ old('nom') }}" required maxlength="120"
                               class="form-control @error('nom') is-invalid @enderror"
                               placeholder="Votre nom et prénom">
                        @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email">Adresse e-mail</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required maxlength="255"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="vous@exemple.com">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="sujet">Sujet</label>
                        <input type="text" name="sujet" id="sujet" value="{{ old('sujet') }}" required maxlength="150"
                               class="form-control @error('sujet') is-invalid @enderror"
                               placeholder="Objet de votre message">
                        @error('sujet') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="contenu">Message</label>
                        <textarea name="contenu" id="contenu" rows="6" required maxlength="5000"
                                  class="form-control @error('contenu') is-invalid @enderror"
                                  placeholder="Écrivez votre message...">{{ old('contenu') }}</textarea>
                        @error('contenu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="contact-actions">
                        <button type="submit" class="btn btn-gith">
                            <i class="fa-solid fa-paper-plane"></i> Envoyer le message
                        </button>
                    </div>
                </form>
            </section>

            <aside class="contact-info">
                <h2>GIThub</h2>
                <p>La plateforme d'annonces et de suivi académique de la filière Génie Informatique et Télécommunications.</p>

                <ul>
                    <li><i class="fa-solid fa-envelope"></i>Réponse par e-mail</li>
                    <li><i class="fa-solid fa-shield-halved"></i>Vos coordonnées ne sont jamais publiées</li>
                    <li><i class="fa-solid fa-clock"></i>Réponse sous 48 heures</li>
                </ul>

                <p class="contact-info-link">
                    <a href="{{ route('about') }}">En savoir plus sur GIThub</a>
                </p>
            </aside>
        </div>

        <footer class="about-footer text-center">
            <p class="mb-0">&copy; {{ date('Y') }} GIThub. Tous droits réservés.</p>
        </footer>
    </main>
</body>
</html>
