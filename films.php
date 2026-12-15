<?php
// Le menu pointe vers films.php : la liste des films est dans l'accueil
require_once __DIR__ . '/includes/fonctions_critiques.php';
header('Location: ' . adresse('index.php#films'));
exit;
