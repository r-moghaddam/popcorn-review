<?php
// admin/genres.php : ajouter, renommer ou supprimer un genre
require_once __DIR__ . '/../includes/init.php';

// Seul l'administrateur (rôle 3) a accès
exigerRole([3]);

$messageSucces = '';
$messageErreur = '';

// Vrai si un autre genre porte déjà ce nom (le nom est UNIQUE dans la base)
function genreExiste(PDO $pdo, string $nom, int $saufId = 0): bool
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM categorie WHERE nom = :nom AND id_categorie <> :id');
    $stmt->execute(['nom' => $nom, 'id' => $saufId]);
    return $stmt->fetchColumn() > 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $idCat = (int) ($_POST['id_categorie'] ?? 0);
    $nomGenre = trim($_POST['nom'] ?? '');

    if ($action === 'ajouter') {
        if ($nomGenre === '') {
            $messageErreur = 'Le nom du genre ne peut pas être vide.';
        } elseif (genreExiste($pdo, $nomGenre)) {
            $messageErreur = 'Le genre « ' . $nomGenre . ' » existe déjà.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO categorie (nom) VALUES (:nom)');
            $stmt->execute(['nom' => $nomGenre]);
            $messageSucces = 'Le genre « ' . $nomGenre . ' » a bien été ajouté.';
        }
    } elseif ($action === 'modifier') {
        if ($idCat <= 0 || $nomGenre === '') {
            $messageErreur = 'Le nom du genre ne peut pas être vide.';
        } elseif (genreExiste($pdo, $nomGenre, $idCat)) {
            $messageErreur = 'Le genre « ' . $nomGenre . ' » existe déjà.';
        } else {
            $stmt = $pdo->prepare('UPDATE categorie SET nom = :nom WHERE id_categorie = :id');
            $stmt->execute(['nom' => $nomGenre, 'id' => $idCat]);
            $messageSucces = 'Le genre a bien été renommé.';
        }
    } elseif ($action === 'supprimer' && $idCat > 0) {
        // Règle du MLD (RESTRICT) : on ne supprime pas un genre encore utilisé par un film
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM appartenir WHERE id_categorie = :id');
        $stmt->execute(['id' => $idCat]);
        $nbFilms = (int) $stmt->fetchColumn();

        if ($nbFilms > 0) {
            $messageErreur = 'Impossible : ce genre est encore utilisé par ' . $nbFilms . ' film(s). Retirez-le d’abord de ces films.';
        } else {
            $stmt = $pdo->prepare('DELETE FROM categorie WHERE id_categorie = :id');
            $stmt->execute(['id' => $idCat]);
            $messageSucces = 'Le genre a bien été supprimé.';
        }
    }
}

$categories = $pdo->query('
    SELECT cat.id_categorie, cat.nom, COUNT(app.id_film) AS nb_films
    FROM categorie cat
    LEFT JOIN appartenir app ON cat.id_categorie = app.id_categorie
    GROUP BY cat.id_categorie, cat.nom
    ORDER BY cat.nom ASC
')->fetchAll();

$titre = 'Administration – Genres';
$pageActive = 'admin';
$ongletAdmin = 'genres';
require __DIR__ . '/../includes/header.php';
?>

<div class="admin">
    <?php require __DIR__ . '/menu-admin.php'; ?>

    <section class="admin-contenu">
        <h1>Genres</h1>

        <?php if ($messageSucces): ?>
            <p class="message message-succes"><?= e($messageSucces) ?></p>
        <?php endif; ?>
        <?php if ($messageErreur): ?>
            <p class="message message-erreur"><?= e($messageErreur) ?></p>
        <?php endif; ?>

        <form method="post" action="" class="card section">
            <input type="hidden" name="action" value="ajouter">
            <div class="form-group">
                <label for="nom">Ajouter un genre</label>
                <input type="text" id="nom" name="nom" maxlength="50" placeholder="Ex : Documentaire" required>
            </div>
            <div class="boutons">
                <button type="submit" class="btn btn-principal">Ajouter</button>
            </div>
        </form>

        <div class="tableau-conteneur">
            <table class="tableau">
                <thead>
                    <tr>
                        <th scope="col">Nom du genre</th>
                        <th scope="col">Films</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <form method="post" action="" class="actions">
                                    <input type="hidden" name="action" value="modifier">
                                    <input type="hidden" name="id_categorie" value="<?= (int) $cat['id_categorie'] ?>">
                                    <label for="genre-<?= (int) $cat['id_categorie'] ?>" class="cache">Nom du genre</label>
                                    <input type="text" id="genre-<?= (int) $cat['id_categorie'] ?>" name="nom" maxlength="50" value="<?= e($cat['nom']) ?>" required>
                                    <button type="submit" class="btn btn-petit">Renommer</button>
                                </form>
                            </td>
                            <td class="texte-doux"><?= (int) $cat['nb_films'] ?></td>
                            <td>
                                <form method="post" action="" class="form-supprimer">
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
</div>

<script src="<?= BASE_URL ?>assets/js/admin.js"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
