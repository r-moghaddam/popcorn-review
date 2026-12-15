<?php
/* =====================================================================
   film.php : page d'un film (infos, note moyenne, critiques)
   ===================================================================== */
require_once __DIR__ . '/includes/fonctions_critiques.php';

$idFilm = (int) ($_GET['id'] ?? 0);

$requete = $pdo->prepare('SELECT * FROM film WHERE id_film = ?');
$requete->execute([$idFilm]);
$film = $requete->fetch(PDO::FETCH_ASSOC);
if (!$film) {
    http_response_code(404);
    exit('Film introuvable.');
}

// Note moyenne et nombre de critiques
$requete = $pdo->prepare('SELECT AVG(note) AS moyenne, COUNT(*) AS total FROM critique WHERE id_film = ?');
$requete->execute([$idFilm]);
$stats = $requete->fetch(PDO::FETCH_ASSOC);

// Genres du film
$requete = $pdo->prepare('SELECT cat.nom FROM categorie cat
                          JOIN appartenir ap ON ap.id_categorie = cat.id_categorie
                          WHERE ap.id_film = ? ORDER BY cat.nom');
$requete->execute([$idFilm]);
$genres = $requete->fetchAll(PDO::FETCH_COLUMN);

$critiques = listerCritiques($pdo, $idFilm);

$titre = $film['titre'];
$pageActive = 'films';
require __DIR__ . '/includes/header.php';
?>
<a href="<?= e(adresse('index.php#films')) ?>" class="lien-retour">← Retour aux films</a>

<section class="film-detail">
    <img src="<?= e(afficheFilm($film['affiche'])) ?>" alt="Affiche de <?= e($film['titre']) ?>" class="affiche affiche-grande">
    <div class="film-infos">
        <div class="genres">
            <?php foreach ($genres as $genre) : ?><span class="chip"><?= e($genre) ?></span><?php endforeach; ?>
        </div>
        <h1><?= e($film['titre']) ?></h1>
        <p class="texte-doux">Réalisé par <?= e($film['realisateur']) ?> · <?= (int) $film['annee'] ?></p>

        <div class="card note-bloc">
            <?php if ((int) $stats['total'] > 0) : ?>
                <span class="note-moyenne"><?= formatNote($stats['moyenne']) ?></span>
                <div>
                    <span class="etoiles"><?= etoiles($stats['moyenne']) ?></span>
                    <p class="texte-doux">Note moyenne · <?= (int) $stats['total'] ?> critique<?= $stats['total'] > 1 ? 's' : '' ?></p>
                </div>
            <?php else : ?>
                <p class="texte-doux">Pas encore de note</p>
            <?php endif; ?>
        </div>

        <p><?= nl2br(e($film['synopsis'])) ?></p>

        <?php if (roleConnecte() >= 2) : ?>
            <a href="<?= e(adresse('critique/ecrire.php?id_film=' . $idFilm)) ?>" class="btn btn-principal">Écrire une critique</a>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <h2>Les critiques de <?= e($film['titre']) ?></h2>
    <?php if (!$critiques) : ?><p class="texte-doux">Aucune critique pour ce film.</p><?php endif; ?>
    <div class="grille-critiques">
        <?php foreach ($critiques as $c) { carteCritique($c, false); } ?>
    </div>
</section>

<script src="<?= e(adresse('assets/js/likes.js')) ?>"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
