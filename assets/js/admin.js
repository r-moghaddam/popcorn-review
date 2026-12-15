document.addEventListener('DOMContentLoaded', () => {
// 1. Confirmation avant toute suppression
const formulairesSuppression = document.querySelectorAll('.form-supprimer');
formulairesSuppression.forEach((form) => {
form.addEventListener('submit', (event) => {
const message = form.dataset.confirm || 'Voulez-vous vraiment supprimer cet élément ?';
if (!confirm(message)) {
event.preventDefault();
}
});
});

// 2. Filtre de recherche dynamique dans les tableaux admin
const champRecherche = document.getElementById('recherche-admin');
if (champRecherche) {
champRecherche.addEventListener('input', () => {
const terme = champRecherche.value.toLowerCase().trim();
const lignes = document.querySelectorAll('.tableau tbody tr');

lignes.forEach((ligne) => {
const texteLigne = ligne.textContent.toLowerCase();
ligne.style.display = texteLigne.includes(terme) ? '' : 'none';
});
});
}
});
