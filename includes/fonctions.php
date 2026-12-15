<?php
// includes/fonctions.php : fonctions générales du site

// Protège un texte avant de l'afficher dans le HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '');
}

// Redirige vers une page du site, puis arrête le script
function rediriger(string $chemin): void
{
    header('Location: ' . BASE_URL . $chemin);
    exit;
}

// Ajoute un message à afficher sur la prochaine page ('succes' ou 'erreur')
function ajouterFlash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

// Renvoie les messages en attente, et les retire de la session
function recupererFlashs(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}
