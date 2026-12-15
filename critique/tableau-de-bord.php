<?php
/* =====================================================================
   critique/tableau-de-bord.php : tableau de bord du critique
   ===================================================================== */
require_once __DIR__ . '/../includes/fonctions_critiques.php';
exigerRole([2, 3]);

$moi = utilisateurConnecte();

$requete = $pdo->prepare("SELECT c.id_critique, c.titre, c.note, c.date_creation, f.titre AS titre_film,
                                 (SELECT COUNT(*) FROM aimer a WHERE a.id_critique = c.id_critique) AS nb_likes
                          FROM critique c
                          JOIN film f ON f.id_film = c.id_film
                          WHERE c.id_utilisateur = ?
                          ORDER BY c.date_creation DESC, c.id_critique DESC");
$requete->execute([$moi['id']]);
$critiques = $requete->fetchAll(PDO::FETCH_ASSOC);

// Statistiques calculées à partir de la liste
$total = count($critiques);
$totalLikes = array_sum(array_column($critiques, 'nb_likes'));
$moyenne = $total ? array_sum(array_column($critiques, 'note')) / $total : 0;

$titre = 'Mon tableau de bord';
$pageActive = 'tableau-de-bord';
require __DIR__ . '/../includes/header.php';
?>
<div class="titre-ligne">
    <div>
        <p class="petit-titre">Tableau de bord</p>
        <h1>Bonjour <?= e($moi['pseudo']) ?></h1>
    </div>
    <a href="<?= e(adresse('critique/ecrire.php')) ?>" class="btn btn-principal">+ Nouvelle critique</a>
</div>

<section class="stats section">
    <div class="card stat">
        <span class="note-moyenne"><?= $total ?></span>
        <span class="texte-doux">Critiques publiées</span>
    </div>
    <div class="card stat">
        <span class="note-moyenne"><?= $total ? formatNote($moyenne) : '-' ?></span>
        <span class="texte-doux">Note moyenne donnée</span>
    </div>
    <div class="card stat">
        <span class="note-moyenne"><?= (int) $totalLikes ?></span>
        <span class="texte-doux">Likes reçus</span>
    </div>
</section>

<section class="section">
    <h2>Mes critiques</h2>
    <?php if (!$critiques) : ?><p class="texte-doux">Vous n'avez pas encore écrit de critique.</p><?php endif; ?>

    <?php if ($critiques) : ?>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead>
                <tr>
                    <th scope="col">Titre</th><th scope="col">Film</th><th scope="col">Note</th>
                    <th scope="col">Date</th><th scope="col">Likes</th><th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($critiques as $c) : ?>
                <tr>
                    <th scope="row"><a href="<?= e(adresse('critique.php?id=' . (int) $c['id_critique'])) ?>"><?= e($c['titre']) ?></a></th>
                    <td><?= e($c['titre_film']) ?></td>
                    <td class="etoiles"><?= etoiles($c['note']) ?></td>
                    <td class="texte-doux"><?= e(date('d/m/Y', strtotime($c['date_creation']))) ?></td>
                    <td><?= (int) $c['nb_likes'] ?></td>
                    <td>
                        <div class="actions">
                            <a href="<?= e(adresse('critique/ecrire.php?id=' . (int) $c['id_critique'])) ?>" class="btn btn-petit">Modifier</a>
                            <form method="post" action="<?= e(adresse('critique/supprimer.php')) ?>"
                                  onsubmit="return confirm('Supprimer cette critique ?');">
                                <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
                                <input type="hidden" name="id_critique" value="<?= (int) $c['id_critique'] ?>">
                                <button type="submit" class="btn btn-petit btn-danger">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
