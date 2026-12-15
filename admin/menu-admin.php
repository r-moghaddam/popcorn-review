<?php
// admin/menu-admin.php : menu à gauche des pages d'administration
// Chaque page définit $ongletAdmin avant de l'inclure ('utilisateurs', 'films', 'critiques' ou 'genres')
$onglets = [
    'utilisateurs' => 'Utilisateurs',
    'films' => 'Films',
    'critiques' => 'Critiques',
    'genres' => 'Genres',
];
?>
<nav class="admin-menu card" aria-label="Menu administration">
    <p class="petit-titre">Administration</p>
    <?php foreach ($onglets as $fichier => $nom): ?>
        <a href="<?= BASE_URL ?>admin/<?= $fichier ?>.php" class="<?= $ongletAdmin === $fichier ? 'actif' : '' ?>"><?= $nom ?></a>
    <?php endforeach; ?>
</nav>
