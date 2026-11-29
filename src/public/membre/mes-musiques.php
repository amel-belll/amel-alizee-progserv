<?php
session_start();

require __DIR__ . '/../../utils/autoloader.php';
require_once __DIR__ . '/../../utils/langue.php';
require_once __DIR__ . '/../../utils/roles.php';

use Musiques\MusiquesManager;

$title = $textes['onglet_mes_musiques'];
$racine = '../';
$page = 'mes-musiques';

// Page réservée aux membres : sinon, redirection vers la connexion
exigerConnexion($racine);

$erreur = null;
$musiques = [];

try {
    $musiquesManager = new MusiquesManager();

    // Les musiques favorites de la personne connectée
    $musiques = $musiquesManager->getMusiquesFavorites($_SESSION['utilisateur_id']);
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
                <span class="titre"><?= htmlspecialchars($textes['mon_espace_mes_musiques']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="liste-musiques">
                <?php if ($erreur !== null) { ?>
                    <p class="message erreur"><?= htmlspecialchars($erreur) ?></p>
                <?php } elseif (empty($musiques)) { ?>
                    <p class="message"><?= htmlspecialchars($textes['mes_musiques_vide']) ?></p>
                    <a href="../musiques/" class="gel-btn green"><?= htmlspecialchars($textes['mes_musiques_voir']) ?></a>
                <?php } ?>

                <?php foreach ($musiques as $musique) { ?>
                    <div class="ligne-musique">
                        <?php if ($musique->getPochette() !== null) { ?>
                            <img src="../images/musiques/<?= htmlspecialchars($musique->getPochette()) ?>" alt="" class="pochette">
                        <?php } else { ?>
                            <div class="pochette"></div>
                        <?php } ?>

                        <div class="infos">
                            <p><b><?= htmlspecialchars($musique->getTitre()) ?></b></p>
                            <p class="texte-doux"><?= htmlspecialchars($musique->getArtiste()) ?></p>
                        </div>

                        <!-- Le cœur plein : un clic retire la musique des favoris, puis on revient ici -->
                        <form method="post" action="../musiques/favori.php">
                            <input type="hidden" name="id_musique" value="<?= $musique->getId() ?>">
                            <input type="hidden" name="action" value="retirer">
                            <input type="hidden" name="retour" value="mes-musiques">
                            <button type="submit" class="coeur" title="<?= htmlspecialchars($textes['galerie_favori_retirer']) ?>" aria-label="<?= htmlspecialchars($textes['galerie_favori_retirer']) ?>">
                                <svg viewBox="0 0 24 24" fill="#e11d48" stroke="#e11d48" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                            </button>
                        </form>

                        <a href="../musiques/index.php?id=<?= $musique->getId() ?>" class="gel-btn sm"><?= htmlspecialchars($textes['musiques_ecouter']) ?></a>
                    </div>
                <?php } ?>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../../components/footer.php'; ?>
</body>

</html>
