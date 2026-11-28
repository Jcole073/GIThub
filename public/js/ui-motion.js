(() => {
    const root = document.documentElement;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const cards = [...document.querySelectorAll('.annonce-card')];

    const themeToggle = document.querySelector('.themeBt');
    const updateThemeButton = () => {
        if (!themeToggle) {
            return;
        }

        const isDark = root.dataset.theme ? root.dataset.theme === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
        themeToggle.setAttribute('aria-pressed', String(isDark));
        themeToggle.setAttribute('aria-label', isDark ? 'Activer le thème clair' : 'Activer le thème sombre');
        themeToggle.querySelector('i')?.classList.replace(isDark ? 'fa-moon' : 'fa-sun', isDark ? 'fa-sun' : 'fa-moon');
    };

    try {
        const savedTheme = window.localStorage.getItem('gith-theme');
        if (savedTheme === 'dark' || savedTheme === 'light') {
            root.dataset.theme = savedTheme;
        }
    } catch {
        // Le thème système reste appliqué si le stockage est indisponible.
    }

    updateThemeButton();
    themeToggle?.addEventListener('click', () => {
        const systemIsDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const isDark = root.dataset.theme ? root.dataset.theme === 'dark' : systemIsDark;
        const nextTheme = isDark ? 'light' : 'dark';
        root.dataset.theme = nextTheme;

        try {
            window.localStorage.setItem('gith-theme', nextTheme);
        } catch {
            // Le changement reste actif pour la page courante.
        }

        updateThemeButton();
    });

    if (!reduceMotion && cards.length > 0 && 'IntersectionObserver' in window) {
        document.documentElement.classList.add('motion-ready');

        const observer = new IntersectionObserver((entries, activeObserver) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    activeObserver.unobserve(entry.target);
                }
            });
        }, { threshold: .08 });

        cards.forEach((card) => observer.observe(card));
    }

    // Le halo de carte suit le pointeur sans changer la structure ni le contenu de la page.
    if (!reduceMotion) {
        cards.forEach((card) => {
            card.addEventListener('pointermove', (event) => {
                if (event.pointerType === 'touch') {
                    return;
                }

                const bounds = card.getBoundingClientRect();
                card.style.setProperty('--mx', `${event.clientX - bounds.left}px`);
                card.style.setProperty('--my', `${event.clientY - bounds.top}px`);
            });
        });
    }

    const banner = document.querySelector('.banner');
    if (banner) {
        const syncHeaderState = () => banner.classList.toggle('is-scrolled', window.scrollY > 8);
        syncHeaderState();
        window.addEventListener('scroll', syncHeaderState, { passive: true });
    }
})();
