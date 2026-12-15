<?php
// connexion.php : se connecter
require_once __DIR__ . '/includes/init.php';

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    // On cherche le compte qui a cet email
    $requete = $pdo->prepare('SELECT id_utilisateur, pseudo, mot_de_passe, role FROM utilisateur WHERE email = ?');
    $requete->execute([$email]);
    $compte = $requete->fetch();

    if ($compte !== false && password_verify($motDePasse, $compte['mot_de_passe'])) {
        // Nouvel identifiant de session à chaque connexion
        session_regenerate_id(true);

        $_SESSION['utilisateur'] = [
            'id' => $compte['id_utilisateur'],
            'pseudo' => $compte['pseudo'],
            'role' => $compte['role'],
        ];

        ajouterFlash('succes', 'Bienvenue, ' . $compte['pseudo'] . ' !');
        rediriger('index.php');
    }

    // Un seul message, qui ne dit pas laquelle des deux informations est fausse
    $erreur = 'Email ou mot de passe incorrect.';
}

$titre = 'Connexion';
$pageActive = 'connexion';
require __DIR__ . '/includes/header.php';
?>

<section class="formulaire card">
    <h1>Se connecter</h1>

    <?php if ($erreur !== ''): ?>
        <p class="message message-erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>

        <div class="form-group">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        </div>

        <div class="case-afficher">
            <input type="checkbox" id="afficher-mdp">
            <label for="afficher-mdp">Afficher le mot de passe</label>
        </div>

        <button type="submit" class="btn btn-principal">Se connecter</button>
    </form>

    <p class="texte-doux">Pas encore de compte ? <a href="<?= BASE_URL ?>inscription.php">S'inscrire</a></p>
</section>

<script src="<?= BASE_URL ?>assets/js/mot-de-passe.js"></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
