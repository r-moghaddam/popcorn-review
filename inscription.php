
<?php
require_once __DIR__ . '/config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($pseudo === '' || $email === '' || $motDePasse === '') {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Adresse email invalide.";
    } elseif (strlen($motDePasse) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {
        $verification = $pdo->prepare(
            "SELECT id_utilisateur FROM utilisateur WHERE email = ?"
        );
        $verification->execute([$email]);

        if ($verification->fetch()) {
            $message = "Cette adresse email est déjà utilisée.";
        } else {
            $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

            $requete = $pdo->prepare(
                "INSERT INTO utilisateur (pseudo, email, mot_de_passe, role)
                 VALUES (?, ?, ?, 1)"
            );

            $requete->execute([$pseudo, $email, $hash]);

            $message = "Inscription réussie ! Vous pouvez vous connecter.";
        }
    }
}
?>

<h1>Créer un compte</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">
    <label>Pseudo :</label>
    <input type="text" name="pseudo" required>

    <label>Email :</label>
    <input type="email" name="email" required>

    <label>Mot de passe :</label>
    <input type="password" name="mot_de_passe" required>

    <button type="submit">S'inscrire</button>
</form>
