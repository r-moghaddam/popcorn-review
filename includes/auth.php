<?php
// includes/auth.php : qui est connecté, et a-t-il le droit d'être ici ?
//
// À la connexion, connexion.php range l'utilisateur dans la session :
//     $_SESSION['utilisateur'] = [
//         'id'     => $compte['id_utilisateur'],
//         'pseudo' => $compte['pseudo'],
//         'role'   => $compte['role'],      // 1 = utilisateur, 2 = critique, 3 = admin
//     ];

// Le tableau de l'utilisateur connecté, ou null
function utilisateurConnecte(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}

// L'utilisateur connecté a-t-il l'un de ces rôles ? Exemple : aLeRole([2, 3])
function aLeRole(array $roles): bool
{
    $utilisateur = utilisateurConnecte();
    return $utilisateur !== null && in_array($utilisateur['role'], $roles, true);
}

// Redirige vers la connexion si personne n'est connecté
function exigerConnexion(): array
{
    $utilisateur = utilisateurConnecte();

    if ($utilisateur === null) {
        // On retient la page demandée, pour y revenir après la connexion
        $_SESSION['retour'] = $_SERVER['REQUEST_URI'];
        ajouterFlash('erreur', 'Connectez-vous pour accéder à cette page.');
        rediriger('connexion.php');
    }

    return $utilisateur;
}

// Refuse l'accès si l'utilisateur n'a aucun des rôles demandés
// Exemple en haut d'une page admin : $utilisateur = exigerRole([3]);
function exigerRole(array $roles): array
{
    $utilisateur = exigerConnexion();

    if (!in_array($utilisateur['role'], $roles, true)) {
        http_response_code(403);
        $titre = 'Accès refusé';
        $pageActive = '';
        require __DIR__ . '/header.php';
        echo '<h1>Accès refusé</h1>';
        echo '<p>Vous n\'avez pas les droits nécessaires pour accéder à cette page.</p>';
        require __DIR__ . '/footer.php';
        exit;
    }

    return $utilisateur;
}
