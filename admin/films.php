<?php
// admin/films.php : ajouter, modifier ou supprimer un film et ses genres
require_once __DIR__ . '/../includes/init.php';

// Seul l'administrateur (rôle 3) a accès
exigerRole([3]);

$messageSucces = '';
$messageErreur = '';
$filmAModifier = null;
$genresDuFilm = [];

// Chargement d'un film en mode modification (films.php?modifier=3)
if (isset($_GET['modifier'])) {
    $idEdit = (int) $_GET['modifier'];
    $stmt = $pdo->prepare('SELECT * FROM film WHERE id_film = :id');
    $stmt->execute(['id' => $idEdit]);
    $filmAModifier = $stmt->fetch();

    if ($filmAModifier) {
        $stmtGenres = $pdo->prepare('SELECT id_categorie FROM appartenir WHERE id_film = :id');
        $stmtGenres->execute(['id' => $idEdit]);
        $genresDuFilm = array_map('intval', array_column($stmtGenres->fetchAll(), 'id_categorie'));
    }
}

// Traitement des formulaires
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'supprimer') {
        $idFilm = (int) ($_POST['id_film'] ?? 0);

        // Règle du MLD (RESTRICT) : on ne supprime pas un film qui a encore des critiques
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM critique WHERE id_film = :id');
        $stmt->execute(['id' => $idFilm]);
        $nbCritiques = (int) $stmt->fetchColumn();

        if ($nbCritiques > 0) {
            $messageErreur = 'Impossible : ce film a encore ' . $nbCritiques . ' critique(s). Supprimez-les d’abord dans « Critiques ».';
        } else {
            // Ses liens avec les genres partent avec lui (ON DELETE CASCADE)
            $stmt = $pdo->prepare('DELETE FROM film WHERE id_film = :id');
            $stmt->execute(['id' => $idFilm]);
            $messageSucces = 'Le film a bien été supprimé.';
        }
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
        } elseif (empty($categoriesChoisies)) {
            // Règle du MCD : un film appartient à au moins un genre (1,n)
            $messageErreur = 'Choisissez au moins un genre.';
        } else {
            if ($affiche === '') {
                $affiche = 'assets/img/affiches/defaut.jpg';
            }

            $valeurs = [
                'titre' => $titreFilm,
                'realisateur' => $realisateur,
                'annee' => $annee,
                'synopsis' => $synopsis,
                'affiche' => $affiche,
            ];

            if ($idFilm > 0) {
                // Modification
                $valeurs['id'] = $idFilm;
                $stmt = $pdo->prepare('UPDATE film SET titre = :titre, realisateur = :realisateur, annee = :annee, synopsis = :synopsis, affiche = :affiche WHERE id_film = :id');
                $stmt->execute($valeurs);

                // On repart de zéro pour ses genres
                $stmt = $pdo->prepare('DELETE FROM appartenir WHERE id_film = :id');
                $stmt->execute(['id' => $idFilm]);
                $messageSucces = 'Le film a bien été modifié.';
            } else {
                // Ajout
                $stmt = $pdo->prepare('INSERT INTO film (titre, realisateur, annee, synopsis, affiche) VALUES (:titre, :realisateur, :annee, :synopsis, :affiche)');
                $stmt->execute($valeurs);
                $idFilm = (int) $pdo->lastInsertId();
                $messageSucces = 'Le film a bien été ajouté.';
            }

            // Association des genres choisis (table appartenir)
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
$films = $pdo->query('SELECT id_film, titre, realisateur, annee FROM film ORDER BY titre ASC')->fetchAll();

$titre = 'Administration – Films';
$pageActive = 'admin';
$ongletAdmin = 'films';
require __DIR__ . '/../includes/header.php';
?>

<div class="admin">
    <?php require __DIR__ . '/menu-admin.php'; ?>

    <section class="admin-contenu">
        <h1>Films</h1>

        <?php if ($messageSucces): ?>
            <p class="message message-succes"><?= e($messageSucces) ?></p>
        <?php endif; ?>
        <?php if ($messageErreur): ?>
            <p class="message message-erreur"><?= e($messageErreur) ?></p>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>admin/films.php" class="card section">
            <h2><?= $filmAModifier ? 'Modifier le film' : 'Ajouter un film' ?></h2>

            <input type="hidden" name="action" value="enregistrer">
            <input type="hidden" name="id_film" value="<?= (int) ($filmAModifier['id_film'] ?? 0) ?>">

            <div class="form-group">
                <label for="titre">Titre</label>
                <input type="text" id="titre" name="titre" maxlength="150" required value="<?= e($filmAModifier['titre'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="realisateur">Réalisateur</label>
                <input type="text" id="realisateur" name="realisateur" maxlength="150" required value="<?= e($filmAModifier['realisateur'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="annee">Année de sortie</label>
                <input type="number" id="annee" name="annee" min="1888" max="2100" required value="<?= (int) ($filmAModifier['annee'] ?? 2026) ?>">
            </div>

            <div class="form-group">
                <label for="affiche">Chemin de l'affiche</label>
                <input type="text" id="affiche" name="affiche" maxlength="255" placeholder="assets/img/affiches/nom-du-film.jpg" value="<?= e($filmAModifier['affiche'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="synopsis">Résumé</label>
                <textarea id="synopsis" name="synopsis" rows="3"><?= e($filmAModifier['synopsis'] ?? '') ?></textarea>
            </div>

            <fieldset class="form-group">
                <legend>Genres (au moins un)</legend>
                <div class="genres">
                    <?php foreach ($toutesCategories as $cat): ?>
                        <label class="chip">
                            <input type="checkbox" name="categories[]" value="<?= (int) $cat['id_categorie'] ?>"
                                <?= in_array((int) $cat['id_categorie'], $genresDuFilm, true) ? 'checked' : '' ?>>
                            <?= e($cat['nom']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <div class="boutons">
                <?php if ($filmAModifier): ?>
                    <a href="<?= BASE_URL ?>admin/films.php" class="btn">Annuler</a>
                <?php endif; ?>
                <button type="submit" class="btn btn-principal"><?= $filmAModifier ? 'Mettre à jour le film' : 'Ajouter le film' ?></button>
            </div>
        </form>

        <div class="form-group">
            <label for="recherche-admin">Rechercher un film</label>
            <input type="text" id="recherche-admin" placeholder="Titre, réalisateur ou année…">
        </div>

        <div class="tableau-conteneur">
            <table class="tableau">
                <thead>
                    <tr>
                        <th scope="col">Titre</th>
                        <th scope="col">Réalisateur</th>
                        <th scope="col">Année</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($films as $f): ?>
                        <tr>
                            <th scope="row"><?= e($f['titre']) ?></th>
                            <td><?= e($f['realisateur']) ?></td>
                            <td class="texte-doux"><?= (int) $f['annee'] ?></td>
                            <td>
                                <div class="actions">
                                    <a href="<?= BASE_URL ?>admin/films.php?modifier=<?= (int) $f['id_film'] ?>" class="btn btn-petit">Modifier</a>
                                    <form method="post" action="" class="form-supprimer">
                                        <input type="hidden" name="action" value="supprimer">
                                        <input type="hidden" name="id_film" value="<?= (int) $f['id_film'] ?>">
                                        <button type="submit" class="btn btn-danger btn-petit">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script src="<?= BASE_URL ?>assets/js/admin.js"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
