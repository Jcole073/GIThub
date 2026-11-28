<div class="menu" id="menu">
    {{-- Bouton de FERMETURE. Le bouton d'OUVERTURE doit être dans la bannière (hors du menu) --}}
    <button type="button" class="btn btn-light menuBt" aria-label="Fermer le menu" aria-expanded="false" aria-controls="menu">
        <i class="fa-solid fa-xmark"></i>
    </button>

    <div class="menu-content">
        <ul>
            {{-- Pages réservées aux utilisateurs connectés (derrière le middleware 'auth') --}}
            @auth
                <li>
                    <a href="{{ route('annonces.index') }}" @class(['active' => request()->routeIs('annonces.*')])>Annonces</a>
                </li>
                <li>
                    <a href="{{ route('evenements.index') }}" @class(['active' => request()->routeIs('evenements.*')])>Événements</a>
                </li>
                <li>
                    <a href="{{ route('posts.index') }}" @class(['active' => request()->routeIs('posts.*')])>Discussion</a>
                </li>
                <li>
                    <a href="{{ route('notes.index') }}" @class(['active' => request()->routeIs('notes.*')])>Mes notes</a>
                </li>
                <li>
                    <a href="{{ route('espace.show') }}" @class(['active' => request()->routeIs('espace.*')])>Mon espace</a>
                </li>
                <li>
                    <a href="{{ route('plannings.index') }}" @class(['active' => request()->routeIs('plannings.*')])>Mon emploi du temps</a>
                </li>

                {{-- Affichage seulement : la vraie protection reste le Gate::authorize du contrôleur --}}
                @can('create', \App\Models\Annonce::class)
                    <li>
                        <a href="{{ route('annonces.create') }}" @class(['active' => request()->routeIs('annonces.create')])>Publier une annonce</a>
                    </li>
                @endcan

                <li>
                    <a href="{{ route('profile.edit') }}" @class(['active' => request()->routeIs('profile.*')])>Mon compte</a>
                </li>
            @endauth

            {{-- Pages publiques --}}
            <li>
                <a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>A propos</a>
            </li>
            <li>
                <a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')])>Contact</a>
            </li>

            {{-- Visiteur non connecté --}}
            @guest
                <li>
                    <a href="{{ route('login') }}">Connexion</a>
                </li>
                {{-- Route::has évite une erreur si tu fermes un jour l'inscription --}}
                @if (Route::has('register'))
                    <li>
                        <a href="{{ route('register') }}">Inscription</a>
                    </li>
                @endif
            @endguest

        </ul>

        {{-- Déconnexion : formulaire POST avec @csrf, jamais un simple lien --}}
        @auth
            <form method="POST" action="{{ route('logout') }}" class="px-4 pb-4">
                @csrf
                <button type="submit" class="btn btn-outline-secondary w-100">Déconnexion</button>
            </form>
        @endauth
    </div>
</div>