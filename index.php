<?php
/* =====================================================================
   index.php : accueil (films filtrables par genre + dernières critiques)
   ===================================================================== */
require_once __DIR__ . '/includes/fonctions_critiques.php';

$genres = $pdo->query('SELECT nom FROM categorie ORDER BY nom')->fetchAll(PDO::FETCH_COLUMN);

$films = $pdo->query("SELECT f.id_film, f.titre, f.affiche,
                             (SELECT GROUP_CONCAT(cat.nom ORDER BY cat.nom SEPARATOR ' · ')
                                FROM appartenir ap JOIN categorie cat ON cat.id_categorie = ap.id_categorie
                               WHERE ap.id_film = f.id_film) AS genres,
                             (SELECT AVG(c.note) FROM critique c WHERE c.id_film = f.id_film) AS moyenne
                      FROM film f ORDER BY f.titre")->fetchAll(PDO::FETCH_ASSOC);

$critiques = listerCritiques($pdo, null, 6);

$titre = 'Accueil';
$pageActive = 'accueil';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
    <h1>Les critiques ciné qui donnent envie d'aller en salle</h1>
    <p class="texte-doux">Lisez l'avis de nos critiques, likez vos préférées et trouvez votre prochain film.</p>
    <a href="#films" class="btn btn-principal">Parcourir les films</a>
</section>

<section class="section" id="films">
    <h2>Les films</h2>
    <div class="filtres">
        <button type="button" class="chip actif">Tous</button>
        <?php foreach ($genres as $genre) : ?>
            <button type="button" class="chip"><?= e($genre) ?></button>
        <?php endforeach; ?>
    </div>

    <div class="grille-films">
        <?php foreach ($films as $f) : ?>
            <a href="<?= e(adresse('film.php?id=' . (int) $f['id_film'])) ?>" class="film">
                <img src="<?= e(afficheFilm($f['affiche'])) ?>" alt="Affiche de <?= e($f['titre']) ?>" class="affiche">
                <strong><?= e($f['titre']) ?></strong>
                <span class="genres-film"><?= e($f['genres']) ?></span>
                <span class="etoiles">
                    <?php if ($f['moyenne'] !== null) : ?>
                        <?= etoiles($f['moyenne']) ?> <span class="texte-doux"><?= formatNote($f['moyenne']) ?></span>
                    <?php else : ?>
                        <span class="texte-doux">Pas encore de note</span>
                    <?php endif; ?>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
    <p id="aucun-film" class="texte-doux masque">Aucun film dans ce genre pour le moment.</p>
</section>

<section class="section" id="critiques">
    <h2>Dernières critiques</h2>
    <?php if (!$critiques) : ?><p class="texte-doux">Aucune critique pour le moment.</p><?php endif; ?>
    <div class="grille-critiques">
        <?php foreach ($critiques as $c) { carteCritique($c); } ?>
    </div>
</section>

<script src="<?= e(adresse('assets/js/filtres.js')) ?>"></script>
<script src="<?= e(adresse('assets/js/likes.js')) ?>"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
