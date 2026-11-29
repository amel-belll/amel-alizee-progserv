<?php
session_start();

require __DIR__ . '/../../utils/autoloader.php';
require_once __DIR__ . '/../../utils/langue.php';

use Images\ImagesManager;

$title = $textes['onglet_galerie'];
$racine = '../';
$page = 'galerie';

// Par défaut : pas d'erreur, aucune image et aucun favori
$erreur = null;
$images = [];
$idsFavoris = [];

try {
    // Création d'une instance de ImagesManager (connexion à la base)
    $imagesManager = new ImagesManager();

    // Récupération de toutes les images
    $images = $imagesManager->getImages();

    // Si le membre est connecté, on récupère ses images favorites
    if (isset($_SESSION['utilisateur_id'])) {
        $idsFavoris = $imagesManager->getIdsFavoris($_SESSION['utilisateur_id']);
    }
} catch (Exception $e) {
    // Si la base ne répond pas, on garde le message pour l'afficher
    $erreur = $e->getMessage();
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
                <span class="titre"><?= htmlspecialchars($textes['galerie_titre']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="fenetre-corps">
                <?php if ($erreur !== null) { ?>
                    <!-- Message si la base de données ne répond pas -->
                    <p class="message erreur"><?= htmlspecialchars($erreur) ?></p>
                <?php } elseif (empty($images)) { ?>
                    <p class="message"><?= htmlspecialchars($textes['galerie_vide']) ?></p>

                <?php } ?>

                <div class="galerie">
                    <?php foreach ($images as $image) { ?>
                        <figure>
                            <img src="../images/galerie/<?= htmlspecialchars($image->getFichier()) ?>" alt="<?= htmlspecialchars($image->getTitre()) ?>">

                            <?php if (isset($_SESSION['utilisateur_id'])) { ?>
                                <?php $estFavorite = in_array($image->getId(), $idsFavoris); ?>
                                <?php $libelleCoeur = $estFavorite ? $textes['galerie_favori_retirer'] : $textes['galerie_favori_ajouter']; ?>

                                <!-- Le cœur : un petit formulaire qui envoie l'image à favori.php -->
                                <form method="post" action="favori.php">
                                    <input type="hidden" name="id_image" value="<?= $image->getId() ?>">
                                    <input type="hidden" name="action" value="<?= $estFavorite ? 'retirer' : 'ajouter' ?>">
                                    <button type="submit" class="coeur" title="<?= htmlspecialchars($libelleCoeur) ?>" aria-label="<?= htmlspecialchars($libelleCoeur) ?>">
                                        <svg viewBox="0 0 24 24" fill="<?= $estFavorite ? '#e11d48' : 'none' ?>" stroke="#e11d48" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                        </svg>
                                    </button>
                                </form>
                            <?php } ?>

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
