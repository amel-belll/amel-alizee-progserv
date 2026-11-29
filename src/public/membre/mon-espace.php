<?php
session_start();

require __DIR__ . '/../../utils/autoloader.php';
require_once __DIR__ . '/../../utils/langue.php';
require_once __DIR__ . '/../../utils/roles.php';

use Utilisateurs\UtilisateursManager;
use Quiz\QuizManager;
use Images\ImagesManager;
use Musiques\MusiquesManager;

$title = $textes['onglet_mon_espace'];
$racine = '../';
$page = 'mon-espace';

// Page réservée aux membres
exigerConnexion($racine);

$erreur = null;
$utilisateur = null;
$dernierResultat = null;
$imagesFavorites = [];
$musiquesFavorites = [];

try {
    $utilisateursManager = new UtilisateursManager();
    $utilisateur = $utilisateursManager->getUtilisateurParId($_SESSION['utilisateur_id']);

    // Le dernier résultat : le premier de la liste (triée du plus récent au plus ancien)
    $quizManager = new QuizManager();
    $resultats = $quizManager->getResultatsUtilisateur($_SESSION['utilisateur_id']);

    if (!empty($resultats)) {
        $dernierResultat = $resultats[0];
    }
    // Les 3 dernières images mises en favori
    // (getImagesFavorites trie déjà de la plus récente à la plus ancienne)
    $imagesManager = new ImagesManager();
    $imagesFavorites = array_slice($imagesManager->getImagesFavorites($_SESSION['utilisateur_id']), 0, 3);
    // Les 3 dernières musiques mises en favori
    $musiquesManager = new MusiquesManager();
    $musiquesFavorites = array_slice($musiquesManager->getMusiquesFavorites($_SESSION['utilisateur_id']), 0, 3);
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
        <?php if ($erreur !== null) { ?>
            <p class="message erreur"><?= htmlspecialchars($erreur) ?></p>
        <?php } elseif ($utilisateur !== null) { ?>

            <div class="mon-espace">
                <!-- Colonne de gauche : avatar, pseudo et humeur -->
                <section class="aero-window">
                    <div class="aero-titlebar">
                        <span class="titre"><?= htmlspecialchars($utilisateur->getPseudo()) ?> — <?= htmlspecialchars($textes['mon_espace_titre']) ?></span>
                        <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
                    </div>

                    <div class="fenetre-corps profil-carte">
                        <!-- L'avatar : l'icône sur un fond de la couleur choisie -->
                        <span class="avatar grand">
                            <img src="../images/avatars/<?= htmlspecialchars($utilisateur->getAvatar()) ?>" alt="">
                        </span>

                        <?php if (isset($_GET['succes'])) { ?>
                            <p class="message succes"><?= htmlspecialchars($textes['profil_modifie']) ?></p>
                        <?php } ?>

                        <h1><?= htmlspecialchars($utilisateur->getPseudo()) ?></h1>

                        <div class="humeur">
                            <p class="en-ligne"><span class="point-vert"></span> <?= htmlspecialchars($textes['mon_espace_en_ligne']) ?></p>
                            <?php if ($utilisateur->getHumeur() !== null) { ?>
                                <p><i>« <?= htmlspecialchars($utilisateur->getHumeur()) ?> »</i></p>
                            <?php } else { ?>
                                <p class="texte-doux"><?= htmlspecialchars($textes['mon_espace_pas_humeur']) ?></p>
                            <?php } ?>
                        </div>

                        <p>
                            <a href="profil.php" class="gel-btn sm"><?= htmlspecialchars($textes['mon_espace_modifier_profil']) ?></a>
                            <a href="mes-resultats.php" class="gel-btn aqua sm"><?= htmlspecialchars($textes['mes_resultats_titre']) ?></a>
                        </p>
                    </div>
                </section>

                <!-- Colonne de droite -->
                <div class="mon-espace-droite">
                    <!-- À propos de moi -->
                    <section class="aero-window">
                        <div class="aero-titlebar">
                            <span class="titre"><?= htmlspecialchars($textes['mon_espace_a_propos']) ?></span>
                            <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
                        </div>
                        <div class="fenetre-corps">
                            <?php if ($utilisateur->getDescription() !== null) { ?>
                                <p class="texte-intro"><?= nl2br(htmlspecialchars($utilisateur->getDescription())) ?></p>
                            <?php } else { ?>
                                <p class="texte-doux"><?= htmlspecialchars($textes['mon_espace_pas_description']) ?></p>
                            <?php } ?>
                        </div>
                    </section>

                    <!-- Dernier résultat de quiz -->
                    <section class="aero-window">
                        <div class="aero-titlebar">
                            <span class="titre"><?= htmlspecialchars($textes['mon_espace_dernier_resultat']) ?></span>
                            <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
                        </div>
                        <div class="fenetre-corps">
                            <?php if ($dernierResultat !== null) { ?>
                                <div class="dernier-resultat">
                                    <?php if ($dernierResultat->getImageAesthetic() !== null) { ?>
                                        <img src="../images/aesthetics/<?= htmlspecialchars($dernierResultat->getImageAesthetic()) ?>" alt="">
                                    <?php } ?>
                                    <div>
                                        <p class="texte-doux"><?= htmlspecialchars($dernierResultat->getTitreQuizTraduit($langue)) ?></p>
                                        <h3><?= htmlspecialchars($dernierResultat->getNomAestheticTraduit($langue)) ?></h3>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <p class="texte-doux"><?= htmlspecialchars($textes['mon_espace_aucun_resultat']) ?></p>
                                <a href="../quiz/" class="gel-btn green sm"><?= htmlspecialchars($textes['mes_resultats_faire']) ?></a>
                            <?php } ?>
                        </div>
                    </section>

                    <!-- Favoris récents (remplis avec les issues des favoris) -->
                    <section class="aero-window">
                        <div class="aero-titlebar">
                            <span class="titre"><?= htmlspecialchars($textes['mon_espace_favoris']) ?></span>
                            <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
                        </div>
                        <div class="fenetre-corps">
                            <?php if (empty($imagesFavorites) && empty($musiquesFavorites)) { ?>
                                <p class="texte-doux"><?= htmlspecialchars($textes['mon_espace_pas_favoris']) ?></p>
                            <?php } else { ?>
                                <?php foreach ($musiquesFavorites as $musique) { ?>
                                    <p>♪ <a href="../musiques/index.php?id=<?= $musique->getId() ?>"><b><?= htmlspecialchars($musique->getTitre()) ?></b></a> — <?= htmlspecialchars($musique->getArtiste()) ?></p>
                                <?php } ?>
                                <div class="favoris-recents">
                                    <?php foreach ($imagesFavorites as $image) { ?>
                                        <a href="mes-images.php">
                                            <img src="../images/galerie/<?= htmlspecialchars($image->getFichier()) ?>" alt="<?= htmlspecialchars($image->getTitre()) ?>">
                                        </a>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                            <p>
                                <a href="mes-musiques.php" class="gel-btn ghost sm"><?= htmlspecialchars($textes['mon_espace_mes_musiques']) ?></a>
                                <a href="mes-images.php" class="gel-btn ghost sm"><?= htmlspecialchars($textes['mon_espace_mes_images']) ?></a>
                            </p>
                        </div>
                    </section>
                </div>
            </div>
        <?php } ?>
    </main>

    <?php require __DIR__ . '/../../components/footer.php'; ?>
</body>

</html>
