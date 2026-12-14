
<?php

session_start();

// Vider les informations de connexion
$_SESSION = [];

// Détruire la session
session_destroy();

// Retourner à la page d'accueil
header('Location: index.php');
exit;
