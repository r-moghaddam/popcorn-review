/* =====================================================================
   assets/js/admin.js : pages d'administration
   ===================================================================== */

// 1. Confirmation avant toute suppression
const formulairesSuppression = document.querySelectorAll(".form-supprimer");

formulairesSuppression.forEach((form) => {
    form.addEventListener("submit", (event) => {
        if (!confirm("Voulez-vous vraiment supprimer cet élément ?")) {
            event.preventDefault();
        }
    });
});

// 2. Recherche dans le tableau, sans recharger la page
const champRecherche = document.getElementById("recherche-admin");

if (champRecherche) {
    champRecherche.addEventListener("input", () => {
        const terme = champRecherche.value.toLowerCase().trim();
        const lignes = document.querySelectorAll(".tableau tbody tr");

        lignes.forEach((ligne) => {
            const texteLigne = ligne.textContent.toLowerCase();

            if (texteLigne.includes(terme)) {
                ligne.classList.remove("masque");
            } else {
                ligne.classList.add("masque");
            }
        });
    });
}
