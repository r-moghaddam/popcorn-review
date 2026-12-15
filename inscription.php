<?php
// inscription.php : créer un compte (rôle 1 = utilisateur)
require_once __DIR__ . '/includes/init.php';

$erreurs = [];
$pseudo = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    // 1. Vérifications des champs
    if ($pseudo === '' || $email === '' || $motDePasse === '') {
        $erreurs[] = 'Tous les champs sont obligatoires.';
    }
    if (mb_strlen($pseudo) > 50) {
        $erreurs[] = 'Le pseudo ne doit pas dépasser 50 caractères.';
    }
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = 'Adresse email invalide.';
    }
    if ($motDePasse !== '' && mb_strlen($motDePasse) < 8) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }
    if ($motDePasse !== $confirmation) {
        $erreurs[] = 'Les deux mots de passe ne sont pas identiques.';
    }

    // 2. Le pseudo et l'email ne doivent pas déjà exister (ils sont UNIQUE dans la base)
    if (empty($erreurs)) {
        $requete = $pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE pseudo = ?');
        $requete->execute([$pseudo]);
        if ($requete->fetchColumn() > 0) {
            $erreurs[] = 'Ce pseudo est déjà utilisé.';
        }

        $requete = $pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE email = ?');
        $requete->execute([$email]);
        if ($requete->fetchColumn() > 0) {
            $erreurs[] = 'Cette adresse email est déjà utilisée.';
        }
    }

    // 3. On crée le compte, avec le mot de passe haché
    if (empty($erreurs)) {
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

        $requete = $pdo->prepare('INSERT INTO utilisateur (pseudo, email, mot_de_passe, role) VALUES (?, ?, ?, 1)');
        $requete->execute([$pseudo, $email, $hash]);

        ajouterFlash('succes', 'Inscription réussie ! Vous pouvez vous connecter.');
        rediriger('connexion.php');
    }
}

$titre = 'Inscription';
$pageActive = 'inscription';
require __DIR__ . '/includes/header.php';
?>

<section class="formulaire card">
    <h1>Créer un compte</h1>

    <?php foreach ($erreurs as $erreur): ?>
        <p class="message message-erreur"><?= e($erreur) ?></p>
    <?php endforeach; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="pseudo">Pseudo</label>
            <input type="text" id="pseudo" name="pseudo" maxlength="50" value="<?= e($pseudo) ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>

        <div class="form-group">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>
            <small class="texte-doux">8 caractères minimum</small>
        </div>

        <div class="form-group">
            <label for="confirmation">Confirmer le mot de passe</label>
            <input type="password" id="confirmation" name="confirmation" minlength="8" required>
        </div>

        <div class="case-afficher">
            <input type="checkbox" id="afficher-mdp">
            <label for="afficher-mdp">Afficher le mot de passe</label>
        </div>

        <button type="submit" class="btn btn-principal">Créer mon compte</button>
    </form>

    <p class="texte-doux">Les nouveaux comptes ont le rôle utilisateur. Pour devenir critique, contactez l'administrateur.</p>
    <p class="texte-doux">Déjà un compte ? <a href="<?= BASE_URL ?>connexion.php">Se connecter</a></p>
</section>

<script src="<?= BASE_URL ?>assets/js/mot-de-passe.js"></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
