<?php
/* =====================================================================
   includes/header.php : début de chaque page (head + en-tête + menu)
   ===================================================================== */

// Démarre la session (si ce n'est pas déjà fait, pour savoir qui est connecté)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Adresse de base du site / les liens marchent depuis n'importe quel dossier
$base = '/popcorn-review/';

// Qui est connecté ? (valeurs remplies à la connexion)
$estConnecte = isset($_SESSION['id_utilisateur']);
$role        = $_SESSION['role'] ?? 0;       // 1 = utilisateur, 2 = critique, 3 = admin
$pseudo      = $_SESSION['pseudo'] ?? '';

// Titre de l'onglet
$titrePage = isset($titre) ? $titre . ' – Popcorn Review' : 'Popcorn Review';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;600;800&display=swap">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>

<header class="entete">
    <a href="<?= $base ?>index.php" class="logo">
        <img src="<?= $base ?>assets/img/logo.png" alt="Logo Popcorn Review" width="40" height="40">
        Popcorn Review
    </a>

    <nav class="menu" aria-label="Menu principal">
        <a href="<?= $base ?>index.php">Critiques</a>
        <a href="<?= $base ?>films.php">Films</a>

        <?php if ($role >= 2) : ?>
            <!-- Critique et admin -->
            <a href="<?= $base ?>critique/tableau-de-bord.php">Mon tableau de bord</a>
        <?php endif; ?>

        <?php if ($role == 3) : ?>
            <!-- Admin seulement -->
            <a href="<?= $base ?>admin/index.php">Administration</a>
        <?php endif; ?>

        <?php if ($estConnecte) : ?>
            <span class="texte-doux"><?= htmlspecialchars($pseudo) ?></span>
            <a href="<?= $base ?>deconnexion.php" class="btn btn-petit">Déconnexion</a>
        <?php else : ?>
            <a href="<?= $base ?>connexion.php">Connexion</a>
            <a href="<?= $base ?>inscription.php" class="btn btn-principal btn-petit">S'inscrire</a>
        <?php endif; ?>
    </nav>
</header>

<main class="conteneur">
