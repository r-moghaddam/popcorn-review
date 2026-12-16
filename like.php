<?php
/* =====================================================================
   like.php - ajoute ou retire un like (appelé en AJAX par assets/js/likes.js)
   ===================================================================== */
require_once __DIR__ . '/includes/init.php';

// La réponse sera du JSON. Langage commun entre Php et Javascript.
header('Content-Type: application/json');

// Seulement en POST. liker modifie la base
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['erreur' => 'Méthode non autorisée']);
    exit;
}

// Il faut être connecté
$utilisateur = utilisateurConnecte();

if ($utilisateur === null) {
    http_response_code(401);
    echo json_encode(['erreur' => 'Connectez-vous pour liker une critique']);
    exit;
}

// L'id de la critique doit être un nombre entier
$idCritique = filter_var($_POST['id_critique'] ?? '', FILTER_VALIDATE_INT);

if ($idCritique === false) {
    http_response_code(400);
    echo json_encode(['erreur' => 'Critique invalide']);
    exit;
}

// La critique doit exister : on récupère aussi son auteur
$requete = $pdo->prepare('SELECT id_utilisateur FROM critique WHERE id_critique = ?');
$requete->execute([$idCritique]);
$idAuteur = $requete->fetchColumn();

if ($idAuteur === false) {
    http_response_code(404);
    echo json_encode(['erreur' => 'Cette critique n\'existe pas']);
    exit;
}

// On ne peut pas aimer sa propre critique
if ((int) $idAuteur === (int) $utilisateur['id']) {
    http_response_code(403);
    echo json_encode(['erreur' => 'Vous ne pouvez pas aimer votre propre critique.']);
    exit;
}

// Like déjà présent ? (1 = oui, 0 = non)
$requete = $pdo->prepare('SELECT COUNT(*) FROM aimer WHERE id_utilisateur = ? AND id_critique = ?');
$requete->execute([$utilisateur['id'], $idCritique]);
$dejaAime = $requete->fetchColumn() > 0;

// Si oui, on retire le like. Sinon, on l'ajoute.
if ($dejaAime) {
    $requete = $pdo->prepare('DELETE FROM aimer WHERE id_utilisateur = ? AND id_critique = ?');
    $requete->execute([$utilisateur['id'], $idCritique]);
    $aime = false;
} else {
    $requete = $pdo->prepare('INSERT INTO aimer (id_utilisateur, id_critique) VALUES (?, ?)');
    $requete->execute([$utilisateur['id'], $idCritique]);
    $aime = true;
}

// Le nouveau nombre de likes de la critique:
$requete = $pdo->prepare('SELECT COUNT(*) FROM aimer WHERE id_critique = ?');
$requete->execute([$idCritique]);
$nombre = (int) $requete->fetchColumn();

// On renvoie la réponse au JavaScript
echo json_encode(['aime' => $aime, 'nombre' => $nombre]);