<?php
/* =====================================================================
   includes/fonctions_critiques.php : fonctions des pages critiques et films (membre 3)
   Inclut includes/init.php, qui fournit $pdo, BASE_URL et les fonctions du cours.
   ===================================================================== */
require_once __DIR__ . '/init.php';

// e(), rediriger(), utilisateurConnecte(), aLeRole() et exigerRole()
// viennent de includes/fonctions.php et includes/auth.php (inclus par init.php).

// Adresse d'une page du site, valable depuis n'importe quel dossier
function adresse(string $chemin): string
{
    return BASE_URL . ltrim($chemin, '/');
}

// L'id de l'utilisateur connecté, ou null
function idConnecte(): ?int
{
    $u = utilisateurConnecte();
    return $u !== null ? (int) $u['id'] : null;
}

// Le rôle de l'utilisateur connecté (0 si personne n'est connecté)
function roleConnecte(): int
{
    $u = utilisateurConnecte();
    return $u !== null ? (int) $u['role'] : 0;
}

// Note sur 5 en étoiles : ★★★★☆
function etoiles($note): string
{
    $n = max(0, min(5, (int) round((float) $note)));
    return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
}

function formatNote($note): string
{
    return number_format((float) $note, 1, ',', '');
}

// "8 novembre 2026" (sans dépendre de l'extension intl)
function formatDate($date): string
{
    $mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
             'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $t = strtotime((string) $date);
    return $t ? date('j', $t) . ' ' . $mois[(int) date('n', $t)] . ' ' . date('Y', $t) : '';
}

function afficheFilm(?string $affiche): string
{
    return adresse($affiche ?: 'assets/img/affiches/defaut.jpg');
}

// Protection CSRF des formulaires POST
function jetonCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verifierCsrf(): void
{
    $envoye = $_POST['csrf'] ?? '';
    if (!is_string($envoye) || !hash_equals($_SESSION['csrf'] ?? '', $envoye)) {
        http_response_code(400);
        exit('Requête invalide.');
    }
}

// Liste de critiques avec film, auteur, nombre de likes et "déjà aimé ?" pour l'utilisateur connecté.
// $idFilm : filtrer sur un film ; $limite : nombre maximum (0 = toutes)
function listerCritiques(PDO $pdo, ?int $idFilm = null, int $limite = 0, ?int $exclure = null): array
{
    $sql = "SELECT c.id_critique, c.titre, c.contenu, c.note, c.date_creation, c.id_film, c.epinglee,
                   f.titre AS titre_film, u.pseudo,
                   (SELECT COUNT(*) FROM aimer a WHERE a.id_critique = c.id_critique) AS nb_likes,
                   (SELECT COUNT(*) FROM aimer a WHERE a.id_critique = c.id_critique AND a.id_utilisateur = ?) AS aime
            FROM critique c
            JOIN film f ON f.id_film = c.id_film
            JOIN utilisateur u ON u.id_utilisateur = c.id_utilisateur
            WHERE 1 = 1";
    $parametres = [idConnecte() ?? 0];
    if ($idFilm !== null) {
        $sql .= ' AND c.id_film = ?';
        $parametres[] = $idFilm;
    }
    if ($exclure !== null) {
        $sql .= ' AND c.id_critique <> ?';
        $parametres[] = $exclure;
    }
    // Les critiques épinglées d'abord (1 avant 0), puis les plus récentes
    $sql .= ' ORDER BY c.epinglee DESC, c.date_creation DESC, c.id_critique DESC';
    if ($limite > 0) {
        $sql .= ' LIMIT ' . (int) $limite;
    }
    $requete = $pdo->prepare($sql);
    $requete->execute($parametres);
    return $requete->fetchAll(PDO::FETCH_ASSOC);
}

// Une carte de critique (le bouton .btn-like est géré par assets/js/likes.js)
function carteCritique(array $c, bool $avecFilm = true): void
{
    $aime = (int) $c['aime'] > 0;
    ?>
    <article class="card<?= $c['epinglee'] ? ' card-epinglee' : '' ?>">
        <?php if ($c['epinglee']) : ?>
            <span class="badge-epingle">📌 Épinglée</span>
        <?php endif; ?>
        <span class="texte-doux">
            <?= $avecFilm ? e($c['titre_film']) . ' · ' : '' ?>par <?= e($c['pseudo']) ?><?= $avecFilm ? '' : ' · ' . e(formatDate($c['date_creation'])) ?>
        </span>
        <h3><?= e($c['titre']) ?></h3>
        <span class="etoiles"><?= etoiles($c['note']) ?></span>
        <p class="texte-doux"><?= e(mb_strimwidth($c['contenu'], 0, 160, '…')) ?></p>
        <div class="card-bas">
            <button type="button" class="btn btn-petit btn-like<?= $aime ? ' actif' : '' ?>" value="<?= (int) $c['id_critique'] ?>">
                <?= $aime ? '♥' : '♡' ?> <?= (int) $c['nb_likes'] ?>
            </button>
            <a href="<?= e(adresse('critique.php?id=' . (int) $c['id_critique'])) ?>">Lire la critique</a>
        </div>
    </article>
    <?php
}

// Une critique avec son film et son auteur
function trouverCritique(PDO $pdo, int $idCritique): ?array
{
    $requete = $pdo->prepare("SELECT c.*, f.titre AS titre_film, f.realisateur, f.annee, f.affiche, u.pseudo,
                                     (SELECT COUNT(*) FROM aimer a WHERE a.id_critique = c.id_critique) AS nb_likes,
                                     (SELECT COUNT(*) FROM aimer a WHERE a.id_critique = c.id_critique AND a.id_utilisateur = ?) AS aime
                              FROM critique c
                              JOIN film f ON f.id_film = c.id_film
                              JOIN utilisateur u ON u.id_utilisateur = c.id_utilisateur
                              WHERE c.id_critique = ?");
    $requete->execute([idConnecte() ?? 0, $idCritique]);
    $ligne = $requete->fetch(PDO::FETCH_ASSOC);
    return $ligne ?: null;
}

// Vérifie les champs du formulaire, renvoie la liste des erreurs
function validerCritique(array $v, PDO $pdo): array
{
    $erreurs = [];
    $requete = $pdo->prepare('SELECT COUNT(*) FROM film WHERE id_film = ?');
    $requete->execute([$v['id_film']]);
    if ($requete->fetchColumn() == 0) {
        $erreurs[] = 'Choisissez un film dans la liste.';
    }
    if ($v['titre'] === '' || mb_strlen($v['titre']) > 150) {
        $erreurs[] = 'Le titre est obligatoire (150 caractères maximum).';
    }
    if (mb_strlen($v['contenu']) < 10) {
        $erreurs[] = 'La critique doit faire au moins 10 caractères.';
    }
    if ($v['note'] < 1 || $v['note'] > 5) {
        $erreurs[] = 'La note doit être comprise entre 1 et 5.';
    }
    return $erreurs;
}
