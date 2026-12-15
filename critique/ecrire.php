<?php
/* =====================================================================
   critique/ecrire.php : écrire une critique, ou modifier la sienne (?id=...)
   ===================================================================== */
require_once __DIR__ . '/../includes/fonctions_critiques.php';
exigerRole([2, 3]);

$idUtilisateur = idConnecte();
$idCritique = (int) ($_GET['id'] ?? $_POST['id_critique'] ?? 0);
$modification = $idCritique > 0;

$valeurs = ['id_film' => (int) ($_GET['id_film'] ?? 0), 'titre' => '', 'contenu' => '', 'note' => 5];

if ($modification) {
    $existante = trouverCritique($pdo, $idCritique);
    if (!$existante) {
        http_response_code(404);
        exit('Critique introuvable.');
    }
    // Seul l'auteur peut modifier sa critique
    if ((int) $existante['id_utilisateur'] !== $idUtilisateur) {
        http_response_code(403);
        exit('Vous ne pouvez modifier que vos propres critiques.');
    }
    $valeurs = [
        'id_film' => (int) $existante['id_film'],
        'titre' => $existante['titre'],
        'contenu' => $existante['contenu'],
        'note' => (int) $existante['note'],
    ];
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();
    $valeurs = [
        'id_film' => (int) ($_POST['id_film'] ?? 0),
        'titre' => trim($_POST['titre'] ?? ''),
        'contenu' => trim($_POST['contenu'] ?? ''),
        'note' => (int) ($_POST['note'] ?? 0),
    ];
    $erreurs = validerCritique($valeurs, $pdo);

    if (!$erreurs) {
        if ($modification) {
            // AND id_utilisateur = ? : on ne peut jamais modifier la critique d'un autre
            $requete = $pdo->prepare('UPDATE critique SET titre = ?, contenu = ?, note = ?, id_film = ?
                                      WHERE id_critique = ? AND id_utilisateur = ?');
            $requete->execute([$valeurs['titre'], $valeurs['contenu'], $valeurs['note'],
                               $valeurs['id_film'], $idCritique, $idUtilisateur]);
            $nouvelId = $idCritique;
        } else {
            // date_creation se remplit toute seule (CURRENT_TIMESTAMP)
            $requete = $pdo->prepare('INSERT INTO critique (titre, contenu, note, id_utilisateur, id_film)
                                      VALUES (?, ?, ?, ?, ?)');
            $requete->execute([$valeurs['titre'], $valeurs['contenu'], $valeurs['note'],
                               $idUtilisateur, $valeurs['id_film']]);
            $nouvelId = (int) $pdo->lastInsertId();
        }
        header('Location: ' . adresse('critique.php?id=' . $nouvelId));
        exit;
    }
}

$films = $pdo->query('SELECT id_film, titre FROM film ORDER BY titre')->fetchAll(PDO::FETCH_ASSOC);

$titre = $modification ? 'Modifier une critique' : 'Écrire une critique';
$pageActive = 'tableau-de-bord';
require __DIR__ . '/../includes/header.php';
?>
<a href="<?= e(adresse('critique/tableau-de-bord.php')) ?>" class="lien-retour">← Mon tableau de bord</a>

<section class="formulaire formulaire-large card">
    <h1><?= $modification ? 'Modifier ma critique' : 'Écrire une critique' ?></h1>

    <?php foreach ($erreurs as $erreur) : ?>
        <p class="message message-erreur"><?= e($erreur) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
        <?php if ($modification) : ?><input type="hidden" name="id_critique" value="<?= $idCritique ?>"><?php endif; ?>

        <div class="form-group">
            <label for="id_film">Film</label>
            <select id="id_film" name="id_film" required>
                <option value="">-- Choisir un film --</option>
                <?php foreach ($films as $f) : ?>
                    <option value="<?= (int) $f['id_film'] ?>" <?= $valeurs['id_film'] === (int) $f['id_film'] ? 'selected' : '' ?>>
                        <?= e($f['titre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="titre">Titre de la critique</label>
            <input type="text" id="titre" name="titre" maxlength="150" required value="<?= e($valeurs['titre']) ?>">
        </div>

        <div class="form-group">
            <label for="note">Note</label>
            <select id="note" name="note" required>
                <?php for ($i = 5; $i >= 1; $i--) : ?>
                    <option value="<?= $i ?>" <?= $valeurs['note'] === $i ? 'selected' : '' ?>><?= $i ?> – <?= etoiles($i) ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="contenu">Votre critique</label>
            <textarea id="contenu" name="contenu" rows="8" required><?= e($valeurs['contenu']) ?></textarea>
        </div>

        <div class="boutons">
            <a href="<?= e(adresse('critique/tableau-de-bord.php')) ?>" class="btn">Annuler</a>
            <button type="submit" class="btn btn-principal"><?= $modification ? 'Enregistrer' : 'Publier la critique' ?></button>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
