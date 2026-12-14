<?php
require_once __DIR__ . '/../includes/init.php';

if (!aLeRole([3])) {
header('Location: ' . BASE_URL . 'connexion.php');
exit;
}

$messageSucces = '';
$messageErreur = '';
$filmAModifier = null;
$genresDuFilm = [];

// Chargement d'un film en mode édition
if (isset($_GET['modifier'])) {
$idEdit = (int) $_GET['modifier'];
$stmt = $pdo->prepare('SELECT * FROM film WHERE id_film = :id');
$stmt->execute(['id' => $idEdit]);
$filmAModifier = $stmt->fetch();

if ($filmAModifier) {
$stmtGenres = $pdo->prepare('SELECT id_categorie FROM appartenir WHERE id_film = :id');
$stmtGenres->execute(['id' => $idEdit]);
$genresDuFilm = array_column($stmtGenres->fetchAll(), 'id_categorie');
}
}

// Traitement des actions POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$action = $_POST['action'] ?? '';

if ($action === 'supprimer') {
$idFilm = (int) ($_POST['id_film'] ?? 0);
$pdo->prepare('DELETE FROM appartenir WHERE id_film = :id')->execute(['id' => $idFilm]);
$pdo->prepare('DELETE FROM critique WHERE id_film = :id')->execute(['id' => $idFilm]);
$pdo->prepare('DELETE FROM film WHERE id_film = :id')->execute(['id' => $idFilm]);
$messageSucces = 'Le film a bien été supprimé.';
} elseif ($action === 'enregistrer') {
$idFilm = (int) ($_POST['id_film'] ?? 0);
$titreFilm = trim($_POST['titre'] ?? '');
$realisateur = trim($_POST['realisateur'] ?? '');
$annee = (int) ($_POST['annee'] ?? 0);
$synopsis = trim($_POST['synopsis'] ?? '');
$affiche = trim($_POST['affiche'] ?? '');
$categoriesChoisies = $_POST['categories'] ?? [];

if ($titreFilm === '' || $realisateur === '' || $annee < 1888) {
$messageErreur = 'Veuillez remplir correctement le titre, le réalisateur et l’année.';
} else {
if ($affiche === '') {
$affiche = 'assets/img/affiches/default.jpg';
}

if ($idFilm > 0) {
// Modification
$stmt = $pdo->prepare(
'UPDATE film SET titre = :titre, realisateur = :realisateur, annee = :annee, synopsis = :synopsis, affiche = :affiche WHERE id_film = :id'
);
$stmt->execute([
'titre' => $titreFilm,
'realisateur' => $realisateur,
'annee' => $annee,
'synopsis' => $synopsis,
'affiche' => $affiche,
'id' => $idFilm,
]);
$pdo->prepare('DELETE FROM appartenir WHERE id_film = :id')->execute(['id' => $idFilm]);
$messageSucces = 'Le film a bien été modifié.';
} else {
// Ajout
$stmt = $pdo->prepare(
'INSERT INTO film (titre, realisateur, annee, synopsis, affiche) VALUES (:titre, :realisateur, :annee, :synopsis, :affiche)'
);
$stmt->execute([
'titre' => $titreFilm,
'realisateur' => $realisateur,
'annee' => $annee,
'synopsis' => $synopsis,
'affiche' => $affiche,
]);
$idFilm = (int) $pdo->lastInsertId();
$messageSucces = 'Le film a bien été ajouté.';
}

// Association des genres dans appartenir
$stmtLien = $pdo->prepare('INSERT INTO appartenir (id_film, id_categorie) VALUES (:id_film, :id_categorie)');
foreach ($categoriesChoisies as $idCat) {
$stmtLien->execute(['id_film' => $idFilm, 'id_categorie' => (int) $idCat]);
}
$filmAModifier = null;
$genresDuFilm = [];
}
}
}

$toutesCategories = $pdo->query('SELECT id_categorie, nom FROM categorie ORDER BY nom ASC')->fetchAll();
$films = $pdo->query('SELECT * FROM film ORDER BY id_film DESC')->fetchAll();

$titre = 'Administration – Films';
$pageActive = 'admin';
require __DIR__ . '/../includes/header.php';
?>

<main class="conteneur">
<h1>Administration – Gestion des films</h1>

<nav class="barre-onglets" aria-label="Menu administration">
<a href="<?= BASE_URL ?>admin/utilisateurs.php" class="chip">Utilisateurs</a>
<a href="<?= BASE_URL ?>admin/films.php" class="chip actif">Films</a>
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
<h2><?= $filmAModifier ? 'Modifier le film' : 'Ajouter un nouveau film' ?></h2>
<form method="post" action="<?= BASE_URL ?>admin/films.php">
<input type="hidden" name="action" value="enregistrer">
<input type="hidden" name="id_film" value="<?= (int) ($filmAModifier['id_film'] ?? 0) ?>">

<div class="form-group">
<label for="titre">Titre du film *</label>
<input type="text" id="titre" name="titre" required value="<?= e($filmAModifier['titre'] ?? '') ?>">
</div>

<div class="form-group">
<label for="realisateur">Réalisateur *</label>
<input type="text" id="realisateur" name="realisateur" required value="<?= e($filmAModifier['realisateur'] ?? '') ?>">
</div>

<div class="form-group">
<label for="annee">Année de sortie *</label>
<input type="number" id="annee" name="annee" min="1888" max="2030" required value="<?= e((string) ($filmAModifier['annee'] ?? '2026')) ?>">
</div>

<div class="form-group">
<label for="affiche">Chemin de l'affiche</label>
<input type="text" id="affiche" name="affiche" placeholder="assets/img/affiches/nom-film.jpg" value="<?= e($filmAModifier['affiche'] ?? '') ?>">
</div>

<div class="form-group">
<label for="synopsis">Synopsis</label>
<textarea id="synopsis" name="synopsis" rows="3"><?= e($filmAModifier['synopsis'] ?? '') ?></textarea>
</div>

<div class="form-group">
<label>Genres associés</label>
<div>
<?php foreach ($toutesCategories as $cat): ?>
<label class="chip">
<input type="checkbox" name="categories[]" value="<?= (int) $cat['id_categorie'] ?>"
<?= in_array((int) $cat['id_categorie'], array_map('intval', $genresDuFilm), true) ? 'checked' : '' ?>>
<?= e($cat['nom']) ?>
</label>
<?php endforeach; ?>
</div>
</div>

<button type="submit" class="btn btn-principal">
<?= $filmAModifier ? 'Mettre à jour le film' : 'Ajouter le film' ?>
</button>
<?php if ($filmAModifier): ?>
<a href="<?= BASE_URL ?>admin/films.php" class="btn">Annuler</a>
<?php endif; ?>
</form>
</section>

<section class="card">
<h2>Liste des films (<?= count($films) ?>)</h2>
<div class="form-group">
<label for="recherche-admin">Filtrer les films</label>
<input type="text" id="recherche-admin" placeholder="Titre, réalisateur ou année...">
</div>

<div class="tableau-conteneur">
<table class="tableau">
<thead>
<tr>
<th>ID</th>
<th>Titre</th>
<th>Réalisateur</th>
<th>Année</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($films as $f): ?>
<tr>
<td><?= (int) $f['id_film'] ?></td>
<td><strong><?= e($f['titre']) ?></strong></td>
<td><?= e($f['realisateur']) ?></td>
<td><?= (int) $f['annee'] ?></td>
<td>
<a href="<?= BASE_URL ?>admin/films.php?modifier=<?= (int) $f['id_film'] ?>" class="btn btn-petit">Modifier</a>
<form method="post" action="" class="form-supprimer" data-confirm="Supprimer le film « <?= e($f['titre']) ?> » et ses critiques ?">
<input type="hidden" name="action" value="supprimer">
<input type="hidden" name="id_film" value="<?= (int) $f['id_film'] ?>">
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

