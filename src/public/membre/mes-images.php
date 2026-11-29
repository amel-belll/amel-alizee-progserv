<?php
session_start();

require __DIR__ . '/../../utils/autoloader.php';
require_once __DIR__ . '/../../utils/langue.php';
require_once __DIR__ . '/../../utils/roles.php';

use Images\ImagesManager;

$title = $textes['onglet_mes_images'];
$racine = '../';
$page = 'mes-images';

// Page réservée aux membres : sinon, redirection vers la connexion
exigerConnexion($racine);

$erreur = null;
$images = [];

try {
    $imagesManager = new ImagesManager();

    // Les images favorites de la personne connectée
    $images = $imagesManager->getImagesFavorites($_SESSION['utilisateur_id']);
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
                <span class="titre"><?= htmlspecialchars($textes['mon_espace_mes_images']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="fenetre-corps">
                <?php if ($erreur !== null) { ?>
                    <p class="message erreur"><?= htmlspecialchars($erreur) ?></p>
                <?php } elseif (empty($images)) { ?>
                    <p class="message"><?= htmlspecialchars($textes['mes_images_vide']) ?></p>
                    <a href="../galerie/" class="gel-btn green"><?= htmlspecialchars($textes['mes_images_voir_galerie']) ?></a>
                <?php } ?>

                <div class="galerie">
                    <?php foreach ($images as $image) { ?>
                        <figure>
                            <img src="../images/galerie/<?= htmlspecialchars($image->getFichier()) ?>" alt="<?= htmlspecialchars($image->getTitre()) ?>">

                            <!-- Le cœur plein : un clic retire l'image des favoris, puis on revient sur cette page -->
                            <form method="post" action="../galerie/favori.php">
                                <input type="hidden" name="id_image" value="<?= $image->getId() ?>">
                                <input type="hidden" name="action" value="retirer">
                                <input type="hidden" name="retour" value="mes-images">
                                <button type="submit" class="coeur" title="<?= htmlspecialchars($textes['galerie_favori_retirer']) ?>" aria-label="<?= htmlspecialchars($textes['galerie_favori_retirer']) ?>">
                                    <svg viewBox="0 0 24 24" fill="#e11d48" stroke="#e11d48" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                    </svg>
                                </button>
                            </form>

                            <figcaption>
                                <span><?= htmlspecialchars($image->getTitre()) ?></span>
                                <span class="chip"><?= htmlspecialchars($textes['categorie_' . $image->getCategorie()]) ?></span>
                            </figcaption>
                        </figure>
                    <?php } ?>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../../components/footer.php'; ?>
</body>

</html>
