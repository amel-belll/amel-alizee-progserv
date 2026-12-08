<?php
session_start();

require __DIR__ . '/../utils/autoloader.php';
require_once __DIR__ . '/../utils/langue.php';

$title = $textes['onglet_403'];
$racine = './';
$page = '403';

// Code HTTP 403 Forbidden : le navigateur sait que l'accès est refusé
http_response_code(403);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($langue) ?>">

<?php require __DIR__ . '/../components/head.php'; ?>

<body>
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>
        <section class="aero-window">
            <div class="aero-titlebar">
                <span class="titre"><?= htmlspecialchars($textes['erreur_403_titre']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="fenetre-corps">
                <p class="message erreur"><?= htmlspecialchars($textes['erreur_403_texte']) ?></p>
                <a href="index.php" class="gel-btn"><?= htmlspecialchars($textes['erreur_403_retour']) ?></a>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
