<?php
session_start();

require __DIR__ . '/../../utils/autoloader.php';
require_once __DIR__ . '/../../utils/langue.php';

use Utilisateurs\UtilisateursManager;

$title = $textes['onglet_validation'];
$racine = '../';
$page = 'validation';

// Par défaut : lien invalide
$message = $textes['validation_echec'];
$reussi = false;

// Le jeton arrive dans l'URL (lien de l'e-mail) : GET
if (isset($_GET['token'])) {
    try {
        $utilisateursManager = new UtilisateursManager();

        if ($utilisateursManager->validerCompte($_GET['token'])) {
            $message = $textes['validation_succes'];
            $reussi = true;
        }
    } catch (Exception $e) {
        $message = $textes['erreur_generale'];
    }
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
                <span class="titre"><?= htmlspecialchars($textes['validation_titre']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="fenetre-corps">
                <p class="message <?= $reussi ? '' : 'erreur' ?>"><?= htmlspecialchars($message) ?></p>

                <?php if ($reussi) { ?>
                    <a href="connexion.php" class="gel-btn green"><?= htmlspecialchars($textes['validation_se_connecter']) ?></a>
                <?php } ?>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../../components/footer.php'; ?>
</body>

</html>
