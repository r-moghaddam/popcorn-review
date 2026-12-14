<?php
require_once __DIR__ . '/../includes/init.php';

// Vérification : seul l'administrateur (rôle 3) a accès
if (!aLeRole([3])) {
header('Location: ' . BASE_URL . 'connexion.php');
exit;
}

$moi = utilisateurConnecte();
$messageSucces = '';
$messageErreur = '';

// Traitement des formulaires (Changement de rôle ou Suppression)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$action = $_POST['action'] ?? '';
$idCible = (int) ($_POST['id_utilisateur'] ?? 0);

if ($idCible === (int) $moi['id']) {
$messageErreur = 'Vous ne pouvez pas modifier ou supprimer votre propre compte administrateur.';
} elseif ($action === 'changer_role') {
$nouveauRole = (int) ($_POST['role'] ?? 1);
if (in_array($nouveauRole, [1, 2, 3], true)) {
$stmt = $pdo->prepare('UPDATE utilisateur SET role = :role WHERE id_utilisateur = :id');
$stmt->execute(['role' => $nouveauRole, 'id' => $idCible]);
$messageSucces = 'Le rôle de l’utilisateur a bien été mis à jour.';
}
} elseif ($action === 'supprimer') {
$stmt = $pdo->prepare('DELETE FROM utilisateur WHERE id_utilisateur = :id');
$stmt->execute(['id' => $idCible]);
$messageSucces = 'L’utilisateur a bien été supprimé.';
}
}

// Récupération de tous les utilisateurs
$stmt = $pdo->query('SELECT id_utilisateur, pseudo, email, role FROM utilisateur ORDER BY role DESC, pseudo ASC');
$utilisateurs = $stmt->fetchAll();

$titre = 'Administration – Utilisateurs';
$pageActive = 'admin';
require __DIR__ . '/../includes/header.php';
?>

<main class="conteneur">
<h1>Administration – Gestion des utilisateurs</h1>

<nav class="barre-onglets" aria-label="Menu administration">
<a href="<?= BASE_URL ?>admin/utilisateurs.php" class="chip actif">Utilisateurs</a>
<a href="<?= BASE_URL ?>admin/films.php" class="chip">Films</a>
<a href="<?= BASE_URL ?>admin/critiques.php" class="chip">Critiques</a>
<a href="<?= BASE_URL ?>admin/genres.php" class="chip">Genres</a>
</nav>

<?php if ($messageSucces): ?>
<div class="message-succes"><?= e($messageSucces) ?></div>
<?php endif; ?>
<?php if ($messageErreur): ?>
<div class="message-erreur"><?= e($messageErreur) ?></div>
<?php endif; ?>

<section class="card">
<div class="form-group">
<label for="recherche-admin">Rechercher un utilisateur</label>
<input type="text" id="recherche-admin" placeholder="Pseudo ou email...">
</div>

<div class="tableau-conteneur">
<table class="tableau">
<thead>
<tr>
<th>ID</th>
<th>Pseudo</th>
<th>Email</th>
<th>Rôle</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($utilisateurs as $u): ?>
<tr>
<td><?= (int) $u['id_utilisateur'] ?></td>
<td><strong><?= e($u['pseudo']) ?></strong></td>
<td class="texte-doux"><?= e($u['email']) ?></td>
<td>
<form method="post" action="">
<input type="hidden" name="action" value="changer_role">
<input type="hidden" name="id_utilisateur" value="<?= (int) $u['id_utilisateur'] ?>">
<select name="role" aria-label="Rôle de <?= e($u['pseudo']) ?>">
<option value="1" <?= (int) $u['role'] === 1 ? 'selected' : '' ?>>1 – Utilisateur</option>
<option value="2" <?= (int) $u['role'] === 2 ? 'selected' : '' ?>>2 – Critique</option>
<option value="3" <?= (int) $u['role'] === 3 ? 'selected' : '' ?>>3 – Administrateur</option>
</select>
<button type="submit" class="btn btn-petit">Enregistrer</button>
</form>
</td>
<td>
<?php if ((int) $u['id_utilisateur'] !== (int) $moi['id']): ?>
<form method="post" action="" class="form-supprimer" data-confirm="Supprimer définitivement <?= e($u['pseudo']) ?> ?">
<input type="hidden" name="action" value="supprimer">
<input type="hidden" name="id_utilisateur" value="<?= (int) $u['id_utilisateur'] ?>">
<button type="submit" class="btn btn-danger btn-petit">Supprimer</button>
</form>
<?php else: ?>
<span class="texte-doux">Compte actuel</span>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</section>
</main>

<script src="<?= BASE_URL ?>assets/js/admin.js"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>

