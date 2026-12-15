/* afficher ou cacher le mot de passe (pages connexion et inscription) */

const caseAfficher = document.querySelector("#afficher-mdp");
const champsMotDePasse = document.querySelectorAll("#mot_de_passe, #confirmation");

caseAfficher.addEventListener("change", () => {
    champsMotDePasse.forEach((champ) => {
        if (caseAfficher.checked) {
            champ.type = "text";
        } else {
            champ.type = "password";
        }
    });
});