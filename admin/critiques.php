<?php
// admin/critiques.php : modérer les critiques (voir et supprimer celles de tout le monde)
require_once __DIR__ . '/../includes/init.php';

// Seul l'administrateur (rôle 3) a accès
exigerRole([3]);

$messageSucces = '';

// Suppression d'une critique (ses likes partent avec elle : ON DELETE CASCADE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
    $idCritique = (int) ($_POST['id_critique'] ?? 0);

    $stmt = $pdo->prepare('DELETE FROM critique WHERE id_critique = :id');
    $stmt->execute(['id' => $idCritique]);
    $messageSucces = 'La critique a bien été supprimée.';
}


// Épingler / désépingler une critique 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'epingler') {
    $idCritique = (int) ($_POST['id_critique'] ?? 0);

    // NOT epinglee / si c'était 0 ça devient 1, si c'était 1 ça devient 0
    $stmt = $pdo->prepare('UPDATE critique SET epinglee = NOT epinglee WHERE id_critique = :id');
    $stmt->execute(['id' => $idCritique]);
    $messageSucces = 'La critique a bien été mise à jour.';
}

// Toutes les critiques, avec le film, l'auteur et le nombre de likes
$critiques = $pdo->query('
    SELECT c.id_critique, c.titre, c.note, c.date_creation, c.epinglee,
           f.titre AS film, u.pseudo AS auteur,
           COUNT(a.id_utilisateur) AS nb_likes
    FROM critique c
    JOIN film f ON f.id_film = c.id_film
    JOIN utilisateur u ON u.id_utilisateur = c.id_utilisateur
    LEFT JOIN aimer a ON a.id_critique = c.id_critique
    GROUP BY c.id_critique, c.titre, c.note, c.date_creation, c.epinglee, f.titre, u.pseudo
    ORDER BY c.date_creation DESC
')->fetchAll();

$titre = 'Administration – Critiques';
$pageActive = 'admin';
$ongletAdmin = 'critiques';
require __DIR__ . '/../includes/header.php';
?>

<div class="admin">
    <?php require __DIR__ . '/menu-admin.php'; ?>

    <section class="admin-contenu">
        <h1>Critiques</h1>

        <?php if ($messageSucces): ?>
            <p class="message message-succes"><?= e($messageSucces) ?></p>
        <?php endif; ?>

        <div class="form-group">
            <label for="recherche-admin">Rechercher une critique</label>
            <input type="text" id="recherche-admin" placeholder="Titre, film ou auteur…">
        </div>

        <div class="tableau-conteneur">
            <table class="tableau">
                <thead>
                    <tr>
                        <th scope="col">Titre</th>
                        <th scope="col">Film</th>
                        <th scope="col">Auteur</th>
                        <th scope="col">Note</th>
                        <th scope="col">Date</th>
                        <th scope="col">Likes</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($critiques as $c): ?>
                        <tr>
                            <th scope="row"><?= $c['epinglee'] ? '📌 ' : '' ?><?= e($c['titre']) ?></th>
                            <td><?= e($c['film']) ?></td>
                            <td><?= e($c['auteur']) ?></td>
                            <td class="etoiles"><?= str_repeat('★', (int) $c['note']) . str_repeat('☆', 5 - (int) $c['note']) ?></td>
                            <td class="texte-doux"><?= date('d/m/Y', strtotime($c['date_creation'])) ?></td>
                            <td><?= (int) $c['nb_likes'] ?></td>
                                                        <td>
                                <div class="actions-ligne">
                                    <form method="post" action="">
                                        <input type="hidden" name="action" value="epingler">
                                        <input type="hidden" name="id_critique" value="<?= (int) $c['id_critique'] ?>">
                                        <button type="submit" class="btn btn-petit"><?= $c['epinglee'] ? 'Désépingler' : 'Épingler' ?></button>
                                    </form>
                                    <form method="post" action="" class="form-supprimer">
                                        <input type="hidden" name="action" value="supprimer">
                                        <input type="hidden" name="id_critique" value="<?= (int) $c['id_critique'] ?>">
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
