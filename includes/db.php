<?php
// includes/db.php : connexion à la base de données
// Après ce fichier, toutes les pages disposent de $pdo.

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOTE . ';port=' . DB_PORT . ';dbname=' . DB_NOM . ';charset=utf8mb4',
        DB_UTILISATEUR,
        DB_MOT_DE_PASSE,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo '<p>Le site est momentanément indisponible. Merci de réessayer plus tard.</p>';
    // En développement seulement, pour comprendre le problème :
    // echo $e->getMessage();
    exit;
}
