<?php
require_once __DIR__ . '/../includes/init.php';

if (!aLeRole([3])) {
header('Location: ' . BASE_URL . 'connexion.php');
exit;
}

$messageSucces = '';
$messageErreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$action = $_POST['action'] ?? '';

if ($action === 'ajouter') {
$nomGenre = trim($_POST['nom'] ?? '');
if ($nomGenre === '') {
$messageErreur = 'Le nom du genre ne peut pas être vide.';
} else {
$stmt = $pdo->prepare('INSERT INTO categorie (nom) VALUES (:nom)');
$stmt->execute(['nom' => $nomGenre]);
$messageSucces = 'Le genre « ' . $nomGenre . ' » a bien été ajouté.';
}
} elseif ($action === 'modifier') {
$idCat = (int) ($_POST['id_categorie'] ?? 0);
$nomGenre = trim($_POST['nom'] ?? '');
if ($idCat > 0 && $nomGenre !== '') {
$stmt = $pdo->prepare('UPDATE categorie SET nom = :nom WHERE id_categorie = :id');
$stmt->execute(['nom' => $nomGenre, 'id' => $idCat]);
$messageSucces = 'Le genre a bien été renommé.';
}
} elseif ($action === 'supprimer') {
$idCat = (int) ($_POST['id_categorie'] ?? 0);
if ($idCat > 0) {
$pdo->prepare('DELETE FROM appartenir WHERE id_categorie = :id')->execute(['id' => $idCat]);
$pdo->prepare('DELETE FROM categorie WHERE id_categorie = :id')->execute(['id' => $idCat]);
$messageSucces = 'Le genre a bien été supprimé.';
}
}
}

$sql = 'SELECT cat.id_categorie, cat.nom, COUNT(app.id_film) AS nb_films
FROM categorie cat
LEFT JOIN appartenir app ON cat.id_categorie = app.id_categorie
GROUP BY cat.id_categorie, cat.nom
ORDER BY cat.nom ASC';
$categories = $pdo->query($sql)->fetchAll();

$titre = 'Administration – Genres';
$pageActive = 'admin';
require __DIR__ . '/../includes/header.php';
?>

<main class="conteneur">
<h1>Administration – Gestion des genres</h1>

<nav class="barre-onglets" aria-label="Menu administration">
<a href="<?= BASE_URL ?>admin/utilisateurs.php" class="chip">Utilisateurs</a>
<a href="<?= BASE_URL ?>admin/films.php" class="chip">Films</a>
<a href="<?= BASE_URL ?>admin/critiques.php" class="chip">Critiques</a>
<a href="<?= BASE_URL ?>admin/genres.php" class="chip actif">Genres</a>
</nav>

<?php if ($messageSucces): ?>
<div class="message-succes"><?= e($messageSucces) ?></div>
<?php endif; ?>
<?php if ($messageErreur): ?>
<div class="message-erreur"><?= e($messageErreur) ?></div>
<?php endif; ?>

<section class="card">
<h2>Ajouter un genre</h2>
<form method="post" action="">
<input type="hidden" name="action" value="ajouter">
<div class="form-group">
<label for="nom">Nom du genre</label>
<input type="text" id="nom" name="nom" placeholder="Ex : Documentaire" required>
</div>
<button type="submit" class="btn btn-principal">Ajouter</button>
</form>
</section>

<section class="card">
<h2>Genres existants (<?= count($categories) ?>)</h2>
<div class="tableau-conteneur">
<table class="tableau">
<thead>
<tr>
<th>ID</th>
<th>Nom du genre</th>
<th>Films associés</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($categories as $cat): ?>
<tr>
<td><?= (int) $cat['id_categorie'] ?></td>
<td>
<form method="post" action="">
<input type="hidden" name="action" value="modifier">
<input type="hidden" name="id_categorie" value="<?= (int) $cat['id_categorie'] ?>">
<input type="text" name="nom" value="<?= e($cat['nom']) ?>" aria-label="Nom du genre" required>
<button type="submit" class="btn btn-petit">Renommer</button>
</form>
</td>
<td class="texte-doux"><?= (int) $cat['nb_films'] ?> film(s)</td>
<td>
<form method="post" action="" class="form-supprimer" data-confirm="Supprimer le genre « <?= e($cat['nom']) ?> » ?">
<input type="hidden" name="action" value="supprimer">
<input type="hidden" name="id_categorie" value="<?= (int) $cat['id_categorie'] ?>">
<button type="submit" class="btn btn-danger btn-petit">Supprimer</button>
</form>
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

