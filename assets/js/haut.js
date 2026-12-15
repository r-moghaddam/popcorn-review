/* assets/js/haut.js : bouton pour remonter en haut de la page */

const boutonHaut = document.querySelector("#bouton-haut");

// Quand on fait défiler la page, le bouton apparait
window.addEventListener("scroll", () => {
    if (window.scrollY > 400) {
        boutonHaut.classList.remove("masque");
    } else {
        boutonHaut.classList.add("masque");
    }
});

boutonHaut.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
});