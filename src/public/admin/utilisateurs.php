<?php
session_start();

require __DIR__ . '/../../utils/autoloader.php';
require_once __DIR__ . '/../../utils/langue.php';
require_once __DIR__ . '/../../utils/roles.php';

use Utilisateurs\UtilisateursManager;

$title = $textes['onglet_admin_utilisateurs'];
$racine = '../';
$page = 'admin';

// Page réservée aux admins
exigerAdmin($racine);

$erreur = null;
$succes = null;
$utilisateurs = [];
$roles = [];

// Message affiché après un changement de rôle réussi (voir la redirection plus bas)
if (isset($_GET['succes']) && $_GET['succes'] === 'role') {
    $succes = $textes['admin_role_modifie'];
}

try {
    $utilisateursManager = new UtilisateursManager();

    // Le formulaire « Changer le rôle » a été envoyé
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_utilisateur']) && isset($_POST['role'])) {
        $idUtilisateur = (int) $_POST['id_utilisateur'];
        $idAdmin = (int) $_SESSION['utilisateur_id'];

        // Si le rôle n'est pas un texte (valeur bizarre envoyée), on le remplace par un texte vide : il sera refusé
        $role = '';
        if (is_string($_POST['role'])) {
            $role = $_POST['role'];
        }

        // Validation côté serveur : lance une exception si le changement est refusé
        $utilisateursManager->validerChangementRole($idUtilisateur, $role, $idAdmin);

        $utilisateursManager->updateRole($idUtilisateur, $role);

        // Redirection (PRG) : recharger la page n'enverra pas le formulaire une 2e fois
        header('Location: utilisateurs.php?succes=role');
        exit;
    }
} catch (Exception $e) {
    // Le message de l'exception est le nom d'une clé de traduction
    $cle = $e->getMessage();

    if (isset($textes[$cle])) {
        $erreur = $textes[$cle];
    } else {
        $erreur = $textes['erreur_generale'];
    }
}

// La liste des utilisateurs et des rôles possibles (chargée après un éventuel changement)
try {
    $utilisateursManager = new UtilisateursManager();
    $utilisateurs = $utilisateursManager->getUtilisateurs();
    $roles = $utilisateursManager->getRolesDisponibles();
} catch (Exception $e) {
    $erreur = $textes['erreur_generale'];
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($langue) ?>">

<?php require __DIR__ . '/../../components/head.php'; ?>

<body>
    <?php require __DIR__ . '/../../components/header.php'; ?>

    <main>
        <section class="aero-window">
            <div class="aero-titlebar">
                <span class="titre"><?= htmlspecialchars($textes['admin_utilisateurs_titre']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="fenetre-corps">
                <p>
                    <a href="index.php" class="gel-btn ghost sm"><?= htmlspecialchars($textes['admin_titre']) ?></a>
                </p>

                <?php if ($erreur !== null) { ?>
                    <p class="message erreur"><?= htmlspecialchars($erreur) ?></p>
                <?php } ?>

                <?php if ($succes !== null) { ?>
                    <p class="message succes"><?= htmlspecialchars($succes) ?></p>
                <?php } ?>

                <table class="tableau-admin">
                    <thead>
                        <tr>
                            <th><?= htmlspecialchars($textes['admin_col_pseudo']) ?></th>
                            <th><?= htmlspecialchars($textes['admin_col_email']) ?></th>
                            <th><?= htmlspecialchars($textes['admin_col_role']) ?></th>
                            <th><?= htmlspecialchars($textes['admin_col_valide']) ?></th>
                            <th><?= htmlspecialchars($textes['admin_col_inscription']) ?></th>
                            <th><?= htmlspecialchars($textes['admin_col_actions']) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($utilisateurs as $utilisateur) { ?>
                            <tr>
                                <td><?= htmlspecialchars($utilisateur->getPseudo()) ?></td>
                                <td><?= htmlspecialchars($utilisateur->getEmail()) ?></td>
                                <td><?= htmlspecialchars($textes['role_' . $utilisateur->getRole()]) ?></td>
                                <td><?= htmlspecialchars($utilisateur->getEstValide() ? $textes['admin_oui'] : $textes['admin_non']) ?></td>
                                <td>
                                    <?php if ($utilisateur->getDateCreation() !== null) { ?>
                                        <?= htmlspecialchars($utilisateur->getDateCreation()->format('d.m.Y')) ?>
                                    <?php } ?>
                                </td>
                                <td>
                                    <?php if ($utilisateur->getId() === (int) $_SESSION['utilisateur_id']) { ?>
                                        <!-- Sa propre ligne : pas de formulaire, on ne peut pas changer son propre rôle -->
                                        <?= htmlspecialchars($textes['admin_role_moi']) ?>
                                    <?php } else { ?>
                                        <form action="utilisateurs.php" method="POST" class="actions-admin">
                                            <input type="hidden" name="id_utilisateur" value="<?= htmlspecialchars($utilisateur->getId()) ?>">

                                            <select name="role" class="aero-input" aria-label="<?= htmlspecialchars($textes['admin_col_role']) ?>">
                                                <?php foreach ($roles as $role) { ?>
                                                    <option value="<?= htmlspecialchars($role) ?>" <?= $role === $utilisateur->getRole() ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($textes['role_' . $role]) ?>
                                                    </option>
                                                <?php } ?>
                                            </select>

                                            <button type="submit" class="gel-btn sm"><?= htmlspecialchars($textes['admin_role_changer']) ?></button>
                                        </form>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../../components/footer.php'; ?>
</body>

</html>
