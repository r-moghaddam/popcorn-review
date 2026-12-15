/* =====================================================================
   assets/js/filtres.js : filtrer les films par genre, sans recharger la page
   ===================================================================== */

// Récupération des boutons de filtre, des films et message
const boutons = document.querySelectorAll(".filtres .chip");
const films = document.querySelectorAll(".grille-films .film");
const messageAucun = document.querySelector("#aucun-film");

// Pour chaque bouton, on écoute le clic
boutons.forEach((bouton) => {
    bouton.addEventListener("click", () => {
        // Le genre choisi, c'est le texte du bouton (ex. "Horreur")
        const genreChoisi = bouton.textContent;

        // Le bouton cliqué devient "actif" (rose), les autres non
        boutons.forEach((b) => {
            b.classList.remove("actif");
        });
        bouton.classList.add("actif");
        
        // On montre ou on cache chaque film
        let nombreVisibles = 0;

        films.forEach((film) => {
            // Les genres écrits dans la carte du film
            const genresDuFilm = film.querySelector(".genres-film").textContent;

            if (genreChoisi === "Tous" || genresDuFilm.includes(genreChoisi)) {
                film.classList.remove("masque");
                nombreVisibles++;
            } else {
                film.classList.add("masque");    
            }
        });

        // Si aucun film -> On affiche le message, sinon on le cache.
        if (nombreVisibles === 0) {
            messageAucun.classList.remove("masque");
        } else {
            messageAucun.classList.add("masque");
        }
    });
});