<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <title>À propos - GIThub</title>
</head>
<body>
    @vite('resources/js/about.js')

    <header class="about-header">
        <nav class="container d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="about-brand">GIThub</a>

            <ul class="about-nav">
                @auth
                    <li><a href="{{ route('annonces.index') }}">Annonces</a></li>
                @endauth
                <li><a href="{{ route('about') }}" aria-current="page">À propos</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                @guest
                    <li><a href="{{ route('login') }}">Connexion</a></li>
                @endguest
            </ul>
        </nav>
    </header>

    <main class="about-page container">

        <section class="about-hero">
            <h1>À propos de GIThub</h1>
            <p class="lead">La plateforme centralisée d'annonces et de suivi de performances académiques dédiée aux étudiants en Génie Informatique et Télécommunications (GIT).</p>
        </section>
      <div class="about-scene">
          

        <section class=" about-slide about-feature row align-items-center g-4">
            <div class="col-12 col-md-5 text-center">
                <div class="img">
                    <img src="{{ asset('images/1.jpg') }}" alt="Suivi des notes" class="img-fluid about-image" style="height: 100%; width: 100%;border-radius: 2vh; object-fit: cover;">
                </div>
            </div>
            <div class="col-12 col-md-7 txt">
                <h2>Suivi des notes</h2>
                <p>Publication sécurisée des notes des étudiants pour assurer un suivi rigoureux et transparent du parcours universitaire.</p>
            </div>
        </section>

        <section class="about-slide about-feature row align-items-center g-4 flex-md-row-reverse">
            <div class="col-12 col-md-5 text-center ">
                <div class="img">
                    <img src="{{ asset('images/2.jpg') }}" alt="Annonces & événements" class="img-fluid about-image" style="height: 100%; width: 100%;border-radius: 2vh; object-fit: cover;">
                </div>
            </div>
            <div class="col-12 col-md-7 txt">
                <h2>Annonces &amp; événements</h2>
                <p>Espace d'actualités récentes et calendrier des événements ayant lieu dans les salles et au sein de la filière.</p>
            </div>
        </section>

        <section class="about-slide about-feature row align-items-center g-4">
            <div class="col-12 col-md-5 text-center">
                <div class="img">
                    <img src="{{ asset('images/3.jpg') }}" alt="Profil étudiant" class="img-fluid about-image" style="height: 100%; width: 100%;border-radius: 2vh; object-fit: cover;">
                </div>
            </div>
            <div class="col-12 col-md-7 txt">
                <h2>Profil étudiant</h2>
                <p>Espace personnalisé pour chaque étudiant afin de consulter en temps réel ses performances et son historique.</p>
            </div>
        </section>
        <section class="about-slide about-info">
    <h2 class="about-info-title">Comment ça marche</h2>
    <div class="about-items">
        <article class="about-item">
            <span class="about-step-num">1</span>
            <h3>Connecte-toi</h3>
            <p>Utilise ton adresse e-mail et ton mot de passe pour accéder à ton espace personnel.</p>
        </article>
        <article class="about-item">
            <span class="about-step-num">2</span>
            <h3>Reste informé</h3>
            <p>Annonces, événements de la salle et discussion de la promotion : tout est au même endroit.</p>
        </article>
        <article class="about-item">
            <span class="about-step-num">3</span>
            <h3>Suis tes notes</h3>
            <p>Chaque note publiée apparaît dans ton espace, avec ta moyenne calculée automatiquement.</p>
        </article>
    </div>
</section>

<section class="about-slide about-info">
    <h2 class="about-info-title">Qui peut faire quoi ?</h2>
    <div class="about-items">
        <article class="about-item">
            <h3><i class="fa-solid fa-user-graduate"></i> Étudiant</h3>
            <ul class="about-list">
                <li><i class="fa-solid fa-check"></i>Consulter les annonces et les événements</li>
                <li><i class="fa-solid fa-check"></i>Voir ses propres notes et sa moyenne</li>
                <li><i class="fa-solid fa-check"></i>Participer à la discussion</li>
                <li><i class="fa-solid fa-check"></i>Modifier son compte</li>
            </ul>
        </article>
        <article class="about-item">
            <h3><i class="fa-solid fa-user-tie"></i> Responsable</h3>
            <ul class="about-list">
                <li><i class="fa-solid fa-check"></i>Publier annonces et événements</li>
                <li><i class="fa-solid fa-check"></i>Saisir les notes de la promotion</li>
                <li><i class="fa-solid fa-check"></i>Modérer la discussion</li>
            </ul>
        </article>
    </div>
</section>

<section class="about-slide about-info">
    <h2 class="about-info-title">Tes données restent protégées</h2>
    <div class="about-items">
        <article class="about-item">
            <h3><i class="fa-solid fa-lock"></i> Notes privées</h3>
            <p>Seuls toi et les responsables voient tes notes.</p>
        </article>
        <article class="about-item">
            <h3><i class="fa-solid fa-key"></i> Mots de passe</h3>
            <p>Ils ne sont jamais stockés en clair.</p>
        </article>
        <article class="about-item">
            <h3><i class="fa-solid fa-eye-slash"></i> Coordonnées</h3>
            <p>Ton e-mail, ton téléphone et ton matricule ne sont jamais montrés aux autres élèves.</p>
        </article>
    </div>
</section>

       <div class="about-progress" aria-hidden="true"><span></span></div>
      </div>
       <section class="about-cta text-center">
            <h2>Conçu pour l'excellence académique</h2>
            <p>Optimisez votre organisation au quotidien, restez informés des échéances et pilotez votre progression.</p>
            <br><br>
                <div style="display: flex; justify-content: center; align-items: center; margin-bottom: 2rem;">
                    <video class="about-video" autoplay muted loop playsinline preload="metadata"
       poster="{{ asset('images/about-poster.jpg') }}">
    <source src="{{ asset('videos/about.mp4') }}" type="video/mp4">
</video>
                </div>
                <br><br>
            @auth
                <a href="{{ route('espace.show') }}" class="btn btn-light btn-lg">Accéder à mon espace</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-light btn-lg">Se connecter</a>
            @endauth
        </section>

        <footer class="about-footer text-center">
            <p class="mb-0">&copy; {{ date('Y') }} GIThub. Tous droits réservés.</p>
        </footer>
    </main>

</body>
</html>