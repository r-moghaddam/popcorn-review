<?php
/* =====================================================================
   critique.php : une critique en entier
   ===================================================================== */
require_once __DIR__ . '/includes/fonctions_critiques.php';

$c = trouverCritique($pdo, (int) ($_GET['id'] ?? 0));
if (!$c) {
    http_response_code(404);
    exit('Critique introuvable.');
}

$estAuteur = idConnecte() !== null && idConnecte() === (int) $c['id_utilisateur'];

// Moyenne du film et autres critiques du même film
$requete = $pdo->prepare('SELECT AVG(note) FROM critique WHERE id_film = ?');
$requete->execute([$c['id_film']]);
$moyenne = $requete->fetchColumn();
$autres = listerCritiques($pdo, (int) $c['id_film'], 3, (int) $c['id_critique']);

$aime = (int) $c['aime'] > 0;
$titre = $c['titre'];
$pageActive = 'accueil';
require __DIR__ . '/includes/header.php';
?>
<a href="<?= e(adresse('film.php?id=' . (int) $c['id_film'])) ?>" class="lien-retour">← <?= e($c['titre_film']) ?></a>

<div class="critique-page">
    <article class="critique-texte">
        <p class="petit-titre">Critique</p>
        <h1><?= e($c['titre']) ?></h1>
        <div class="auteur">
            <span class="avatar"><?= e(mb_strtoupper(mb_substr($c['pseudo'], 0, 1))) ?></span>
            <span><?= e($c['pseudo']) ?></span>
            <span class="texte-doux"><?= e(formatDate($c['date_creation'])) ?></span>
            <span class="etoiles"><?= etoiles($c['note']) ?></span>
        </div>

        <p><?= nl2br(e($c['contenu'])) ?></p>

        <button type="button" class="btn btn-like<?= $aime ? ' actif' : '' ?>" value="<?= (int) $c['id_critique'] ?>">
            <?= $aime ? '♥' : '♡' ?> <?= (int) $c['nb_likes'] ?>
        </button>

        <?php if ($estAuteur) : ?>
            <div class="actions">
                <a href="<?= e(adresse('critique/ecrire.php?id=' . (int) $c['id_critique'])) ?>" class="btn btn-petit">Modifier</a>
                <form method="post" action="<?= e(adresse('critique/supprimer.php')) ?>"
                      onsubmit="return confirm('Supprimer cette critique ?');">
                    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
                    <input type="hidden" name="id_critique" value="<?= (int) $c['id_critique'] ?>">
                    <button type="submit" class="btn btn-petit btn-danger">Supprimer</button>
                </form>
            </div>
        <?php endif; ?>
    </article>

    <aside class="critique-cote">
        <a href="<?= e(adresse('film.php?id=' . (int) $c['id_film'])) ?>" class="card film-mini">
            <img src="<?= e(afficheFilm($c['affiche'])) ?>" alt="Affiche de <?= e($c['titre_film']) ?>" class="affiche">
            <div>
                <strong><?= e($c['titre_film']) ?></strong>
                <p class="texte-doux"><?= e($c['realisateur']) ?> · <?= (int) $c['annee'] ?></p>
                <?php if ($moyenne !== null) : ?>
                    <span class="etoiles"><?= etoiles($moyenne) ?></span> <span class="texte-doux"><?= formatNote($moyenne) ?></span>
                <?php endif; ?>
            </div>
        </a>

        <?php if ($autres) : ?>
            <h2>Autres critiques du film</h2>
            <?php foreach ($autres as $a) : ?>
                <a href="<?= e(adresse('critique.php?id=' . (int) $a['id_critique'])) ?>" class="card">
                    <strong><?= e($a['titre']) ?></strong>
                    <span class="texte-doux">par <?= e($a['pseudo']) ?> · <?= etoiles($a['note']) ?></span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </aside>
</div>

<script src="<?= e(adresse('assets/js/likes.js')) ?>"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
