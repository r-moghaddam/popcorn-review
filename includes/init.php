<?php
// PROVISOIRE : Ã  supprimer dÃ¨s que le vrai init.php du membre 2 est sur main
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
define('BASE_URL', '/popcorn-review/');

$pdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=popcorn_review;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function utilisateurConnecte(): ?array
{
    $u = $_SESSION['utilisateur'] ?? null;
    if (!is_array($u)) {
        return null;
    }
    return ['id' => (int) $u['id_utilisateur'], 'pseudo' => $u['pseudo'], 'role' => (int) $u['role']];
}

function aLeRole(array $roles): bool
{
    $u = utilisateurConnecte();
    return $u !== null && in_array($u['role'], $roles, true);
}
