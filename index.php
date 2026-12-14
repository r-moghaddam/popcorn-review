
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Popcorn Review</title>
</head>
<body>

    <h1>Bienvenue sur Popcorn Review !</h1>

    <?php if (isset($_SESSION['utilisateur'])): ?>
        <p>Bonjour <?= htmlspecialchars($_SESSION['utilisateur']['pseudo']) ?> !</p>
        <a href="deconnexion.php">Se déconnecter</a>
    <?php else: ?>
        <a href="inscription.php">Créer un compte</a>
        <br>
        <a href="connexion.php">Se connecter</a>
    <?php endif; ?>

</body>
</html>
