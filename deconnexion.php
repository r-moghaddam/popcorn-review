<?php
// deconnexion.php : se déconnecter (en POST, depuis le bouton du header)
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // On vide puis on détruit la session
    $_SESSION = [];
    session_destroy();

    // Nouvelle session vide, pour pouvoir y ranger le message
    session_start();
    ajouterFlash('succes', 'Vous êtes déconnecté.');
}

rediriger('index.php');
