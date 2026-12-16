/* =====================================================================
   assets/js/likes.js : liker une critique sans recharger la page (AJAX)
   ===================================================================== */

const ADRESSE_LIKE = "/popcorn-review/like.php";

const boutonsLike = document.querySelectorAll(".btn-like");

boutonsLike.forEach((bouton) => {
    bouton.addEventListener("click", () => {

        // On prépare les données à envoyer : l'id de la critique.
        const donnees = new FormData();
        donnees.append("id_critique", bouton.value);

        // envoie la demande à like.php, sans recharger la page.
        fetch(ADRESSE_LIKE, { method: "POST", body: donnees })
            .then((reponse) => {
                // Si non-connecté :
                if (reponse.status === 401) {
                    alert("Connectez-vous pour liker une critique.");
                    return null;
                }
                return reponse.json();
            })
            .then((resultat) => {
                if (resultat === null) {
                    return;
                }
                if (resultat.erreur) {
                    alert(resultat.erreur);
                    return;
                }

                if (resultat.aime) {
                    bouton.textContent = "♥ " + resultat.nombre;
                    bouton.classList.add("actif");
                } else {
                    bouton.textContent = "♡ " + resultat.nombre;
                    bouton.classList.remove("actif");
                }
            })
            .catch(() => {
                alert("Le like n'a pas pu être enregistré. Réessayez.");
            });
    });
});