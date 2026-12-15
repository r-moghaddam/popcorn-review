<?php
/* =====================================================================
   critique/supprimer.php : supprimer sa propre critique (POST uniquement)
   Les likes liés sont supprimés automatiquement (ON DELETE CASCADE sur aimer).
   ===================================================================== */
require_once __DIR__ . '/../includes/fonctions_critiques.php';
exigerRole([2, 3]);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . adresse('critique/tableau-de-bord.php'));
    exit;
}
verifierCsrf();

$idCritique = (int) ($_POST['id_critique'] ?? 0);

$requete = $pdo->prepare('SELECT id_utilisateur FROM critique WHERE id_critique = ?');
$requete->execute([$idCritique]);
$auteur = $requete->fetchColumn();

if ($auteur === false) {
    http_response_code(404);
    exit('Critique introuvable.');
}
if ((int) $auteur !== idConnecte()) {
    http_response_code(403);
    exit('Vous ne pouvez supprimer que vos propres critiques.');
}

$requete = $pdo->prepare('DELETE FROM critique WHERE id_critique = ? AND id_utilisateur = ?');
$requete->execute([$idCritique, idConnecte()]);

header('Location: ' . adresse('critique/tableau-de-bord.php'));
exit;
