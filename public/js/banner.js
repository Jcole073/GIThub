const menu = document.querySelector(".menu");
if (menu) {
    document.querySelectorAll(".menuBt").forEach((bouton) => {
        bouton.addEventListener("click", () => {
            const ouvert = menu.classList.toggle("open");
            bouton.setAttribute("aria-expanded", ouvert);
        });
    });
}