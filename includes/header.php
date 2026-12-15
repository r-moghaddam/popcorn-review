<?php
// includes/header.php : début de chaque page
// Chaque page définit $titre et $pageActive avant de l'inclure :
//   $titre = 'Films';
//   $pageActive = 'films';
//   require __DIR__ . '/includes/header.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · <?= NOM_SITE ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;600;800&display=swap">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
    <header class="entete">
        <a class="logo" href="<?= BASE_URL ?>">
            <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Logo Popcorn Review" width="40" height="40">
            <?= NOM_SITE ?>
        </a>

        <nav class="menu">
            <a href="<?= BASE_URL ?>index.php#critiques" class="<?= $pageActive === 'accueil' ? 'actif' : '' ?>">Critiques</a>
            <a href="<?= BASE_URL ?>films.php" class="<?= $pageActive === 'films' ? 'actif' : '' ?>">Films</a>

            <?php if (aLeRole([2, 3])): ?>
                <a href="<?= BASE_URL ?>critique/tableau-de-bord.php" class="<?= $pageActive === 'tableau-de-bord' ? 'actif' : '' ?>">Mon tableau de bord</a>
            <?php endif; ?>

            <?php if (aLeRole([3])): ?>
                <a href="<?= BASE_URL ?>admin/index.php" class="<?= $pageActive === 'admin' ? 'actif' : '' ?>">Administration</a>
            <?php endif; ?>

            <?php if (utilisateurConnecte() !== null): ?>
                <span class="texte-doux"><?= e(utilisateurConnecte()['pseudo']) ?></span>
                <form method="post" action="<?= BASE_URL ?>deconnexion.php">
                    <button type="submit" class="btn btn-petit">Se déconnecter</button>
                </form>
            <?php else: ?>
                <a href="<?= BASE_URL ?>connexion.php" class="<?= $pageActive === 'connexion' ? 'actif' : '' ?>">Se connecter</a>
                <a href="<?= BASE_URL ?>inscription.php" class="btn btn-principal btn-petit">S'inscrire</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="conteneur">
        <?php foreach (recupererFlashs() as $flash): ?>
            <p class="message message-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
        <?php endforeach; ?>
