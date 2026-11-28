import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

const mm = gsap.matchMedia();
const PAS = 140;   // % d'écran de défilement par transition : monte-le pour allonger la séquence

// ===== Animations simples (sauf si « réduire les animations » est activé) =====
mm.add("(prefers-reduced-motion: no-preference)", () => {
    gsap.to(".about-hero", {
        opacity: 0, y: -80, ease: "none",
        scrollTrigger: { trigger: ".about-hero", start: "top 10%", end: "bottom top", scrub: true },
    });

    gsap.from(".about-cta > :not(br)", {
        opacity: 0, y: 50, duration: 0.8, stagger: 0.15,
        scrollTrigger: { trigger: ".about-cta", start: "top 80%" },
    });
});

// ===== Scène fixée : grand écran seulement =====
mm.add("(min-width: 768px) and (prefers-reduced-motion: no-preference)", () => {
    const scene = document.querySelector(".about-scene");
    const slides = gsap.utils.toArray(".about-scene .about-slide");
    if (!scene || slides.length < 2) return;

    scene.classList.add("is-pinned");

    // Les morceaux de chaque écran (ce qui n'existe pas vaut null / liste vide)
    const parts = slides.map((s) => ({
        estInfo: s.classList.contains("about-info"),
        img: s.querySelector(".img"),
        photo: s.querySelector(".about-image"),
        txt: s.querySelector(".txt"),
        textes: s.querySelectorAll(".txt h2, .txt p"),
        titre: s.querySelector(".about-info-title"),
        items: s.querySelectorAll(".about-item"),
    }));
    const photos = parts.filter((p) => p.photo).map((p) => p.photo);
    const cote = (i) => (i % 2 === 0 ? -1 : 1);   // -1 : image à gauche, 1 : à droite

    // Pastilles de navigation, créées ici : si le JS ne tourne pas, elles n'existent pas
    const dots = document.createElement("div");
    dots.className = "about-dots";
    dots.setAttribute("aria-hidden", "true");
    dots.innerHTML = slides.map(() => "<i></i>").join("");
    scene.appendChild(dots);
    const pastilles = dots.querySelectorAll("i");
    const activer = (n) => pastilles.forEach((p, k) => p.classList.toggle("on", k === n));
    activer(0);

    const tl = gsap.timeline({
        defaults: { ease: "power2.inOut" },
        scrollTrigger: {
            trigger: scene,
            start: "top top",
            end: "+=" + (slides.length - 1) * PAS + "%",
            pin: true,
            scrub: 1,
            anticipatePin: 1,
            // markers: true,
        },
    });

    gsap.set(photos, { scale: 1.2 });

    slides.forEach((_, i) => {
        if (i === 0) return;
        const prev = parts[i - 1];
        const cur = parts[i];
        const c = cote(i);
        const t = "t" + i;
        tl.addLabel(t);

        // ----- SORTIE de l'écran précédent -----
        if (prev.estInfo) {
            tl.to(prev.items, { opacity: 0, y: -60, scale: 0.9, stagger: 0.08, duration: 0.8 }, t)
              .to(prev.titre, { opacity: 0, y: -40, duration: 0.8 }, t);
        } else {
            tl.to(prev.img, { opacity: 0, y: -90, rotation: cote(i - 1) * 18, scale: 0.8, duration: 1 }, t)
              .to(prev.txt, { opacity: 0, x: -cote(i - 1) * 120, duration: 1 }, t);
        }

        // ----- ENTRÉE de l'écran suivant -----
        if (cur.estInfo) {
            tl.fromTo(cur.titre, { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 0.7 }, t + "+=0.4")
              .fromTo(cur.items, { opacity: 0, y: 80, scale: 0.9 },
                  { opacity: 1, y: 0, scale: 1, duration: 0.8, stagger: 0.2, ease: "back.out(1.4)" }, t + "+=0.6");
        } else {
            tl.fromTo(cur.img,
                    { opacity: 0, x: c * 220, rotation: c * -25, scale: 0.7 },
                    { opacity: 1, x: 0, rotation: 0, scale: 1, duration: 1.2, ease: "back.out(1.3)" }, t + "+=0.3")
              .fromTo(cur.txt, { opacity: 0, x: -c * 140 }, { opacity: 1, x: 0, duration: 1 }, t + "+=0.4")
              .fromTo(cur.textes, { opacity: 0, y: 30 },
                    { opacity: 1, y: 0, duration: 0.6, stagger: 0.15 }, t + "+=0.7");
        }
    });

    // ----- Effets qui durent pendant TOUTE la scène -----
    const total = tl.duration();
    tl.fromTo(photos, { yPercent: -8 }, { yPercent: 8, ease: "none", duration: total }, 0);
    tl.to(document.documentElement, { "--fond-zoom": 1.25, ease: "none", duration: total }, 0);
    tl.fromTo(".about-progress span", { scaleX: 0 }, { scaleX: 1, ease: "none", duration: total }, 0);

    // Pastille active : calculée d'après la position de la timeline (marche aussi en remontant)
    tl.eventCallback("onUpdate", () => {
        const now = tl.time();
        let idx = 0;
        for (let i = 1; i < slides.length; i++) {
            if (now >= tl.labels["t" + i] + 0.6) idx = i;
        }
        activer(idx);
    });

    return () => {
        scene.classList.remove("is-pinned");
        dots.remove();
    };
});

window.addEventListener("load", () => ScrollTrigger.refresh());