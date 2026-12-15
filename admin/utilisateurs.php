<?php
// admin/utilisateurs.php : changer le rôle d'un utilisateur ou le supprimer
require_once __DIR__ . '/../includes/init.php';

// Seul l'administrateur (rôle 3) a accès
$moi = exigerRole([3]);

$messageSucces = '';
$messageErreur = '';

// Traitement des formulaires (changement de rôle ou suppression)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $idCible = (int) ($_POST['id_utilisateur'] ?? 0);

    if ($idCible === (int) $moi['id']) {
        $messageErreur = 'Vous ne pouvez pas modifier ou supprimer votre propre compte administrateur.';
    } elseif ($action === 'changer_role') {
        $nouveauRole = (int) ($_POST['role'] ?? 1);
        if (in_array($nouveauRole, [1, 2, 3], true)) {
            $stmt = $pdo->prepare('UPDATE utilisateur SET role = :role WHERE id_utilisateur = :id');
            $stmt->execute(['role' => $nouveauRole, 'id' => $idCible]);
            $messageSucces = 'Le rôle de l’utilisateur a bien été mis à jour.';
        }
    } elseif ($action === 'supprimer') {
        // Ses critiques et ses likes sont supprimés avec lui (ON DELETE CASCADE)
        $stmt = $pdo->prepare('DELETE FROM utilisateur WHERE id_utilisateur = :id');
        $stmt->execute(['id' => $idCible]);
        $messageSucces = 'L’utilisateur a bien été supprimé.';
    }
}

// Récupération de tous les utilisateurs
$utilisateurs = $pdo->query('SELECT id_utilisateur, pseudo, email, role FROM utilisateur ORDER BY role DESC, pseudo ASC')->fetchAll();

$titre = 'Administration – Utilisateurs';
$pageActive = 'admin';
$ongletAdmin = 'utilisateurs';
require __DIR__ . '/../includes/header.php';
?>

<div class="admin">
    <?php require __DIR__ . '/menu-admin.php'; ?>

    <section class="admin-contenu">
        <h1>Utilisateurs</h1>

        <?php if ($messageSucces): ?>
            <p class="message message-succes"><?= e($messageSucces) ?></p>
        <?php endif; ?>
        <?php if ($messageErreur): ?>
            <p class="message message-erreur"><?= e($messageErreur) ?></p>
        <?php endif; ?>

        <div class="form-group">
            <label for="recherche-admin">Rechercher un utilisateur</label>
            <input type="text" id="recherche-admin" placeholder="Pseudo ou email…">
        </div>

        <div class="tableau-conteneur">
            <table class="tableau">
                <thead>
                    <tr>
                        <th scope="col">Pseudo</th>
                        <th scope="col">Email</th>
                        <th scope="col">Rôle</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $u): ?>
                        <tr>
                            <th scope="row"><?= e($u['pseudo']) ?></th>
                            <td class="texte-doux"><?= e($u['email']) ?></td>
                            <td>
                                <form method="post" action="" class="actions">
                                    <input type="hidden" name="action" value="changer_role">
                                    <input type="hidden" name="id_utilisateur" value="<?= (int) $u['id_utilisateur'] ?>">
                                    <label for="role-<?= (int) $u['id_utilisateur'] ?>" class="cache">Rôle de <?= e($u['pseudo']) ?></label>
                                    <select id="role-<?= (int) $u['id_utilisateur'] ?>" name="role">
                                        <option value="1" <?= (int) $u['role'] === 1 ? 'selected' : '' ?>>Utilisateur</option>
                                        <option value="2" <?= (int) $u['role'] === 2 ? 'selected' : '' ?>>Critique</option>
                                        <option value="3" <?= (int) $u['role'] === 3 ? 'selected' : '' ?>>Administrateur</option>
                                    </select>
                                    <button type="submit" class="btn btn-petit">Enregistrer</button>
                                </form>
                            </td>
                            <td>
                                <?php if ((int) $u['id_utilisateur'] !== (int) $moi['id']): ?>
                                    <form method="post" action="" class="form-supprimer">
                                        <input type="hidden" name="action" value="supprimer">
                                        <input type="hidden" name="id_utilisateur" value="<?= (int) $u['id_utilisateur'] ?>">
                                        <button type="submit" class="btn btn-danger btn-petit">Supprimer</button>
                                    </form>
                                <?php else: ?>
                                    <span class="texte-doux">Compte actuel</span>
                                <?php endif; ?>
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
