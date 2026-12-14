
<?php
session_start();

require_once __DIR__ . '/config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $requete = $pdo->prepare(
        "SELECT * FROM utilisateur WHERE email = ?"
    );
    $requete->execute([$email]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        session_regenerate_id(true);

        $_SESSION['utilisateur'] = [
            'id_utilisateur' => $utilisateur['id_utilisateur'],
            'pseudo' => $utilisateur['pseudo'],
            'email' => $utilisateur['email'],
            'role' => $utilisateur['role']
        ];

        header('Location: index.php');
        exit;
    } else {
        $message = "Email ou mot de passe incorrect.";
    }
}
?>

<h1>Connexion</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">
    <label>Email :</label>
    <input type="email" name="email" required>

    <label>Mot de passe :</label>
    <input type="password" name="mot_de_passe" required>

    <button type="submit">Se connecter</button>
</form>
