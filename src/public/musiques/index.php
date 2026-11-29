<?php
session_start();

require __DIR__ . '/../../utils/autoloader.php';
require_once __DIR__ . '/../../utils/langue.php';
require_once __DIR__ . '/../../utils/roles.php';

use Musiques\MusiquesManager;

$title = $textes['onglet_musiques'];
$racine = '../';
$page = 'musiques';

// Par défaut : pas d'erreur et aucune musique
$erreur = null;
$musiques = [];
$idsFavoris = [];

try {
    // Création d'une instance de MusiquesManager (connexion à la base)
    $musiquesManager = new MusiquesManager();

    // Récupération de toutes les musiques
    $musiques = $musiquesManager->getMusiques();
    // Si le membre est connecté, on récupère ses musiques favorites
    if (isset($_SESSION['utilisateur_id'])) {
        $idsFavoris = $musiquesManager->getIdsFavoris($_SESSION['utilisateur_id']);
    }
} catch (Exception $e) {
    // Si la base ne répond pas, on garde le message pour l'afficher
    $erreur = $e->getMessage();
}

// Musique affichée dans le lecteur : celle choisie dans l'URL (?id=…), sinon la première
$musiqueChoisie = null;

if (!empty($musiques)) {
    $musiqueChoisie = $musiques[0];
}

if (isset($_GET["id"])) {
    $idChoisi = (int) $_GET["id"];

    foreach ($musiques as $musique) {
        if ($musique->getId() === $idChoisi) {
            $musiqueChoisie = $musique;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($langue) ?>">

<?php require __DIR__ . '/../../components/head.php'; ?>

<body>
    <?php require __DIR__ . '/../../components/header.php'; ?>

    <main class="musiques">
        <!-- Colonne de gauche : la liste des musiques -->
        <section class="aero-window">
            <div class="aero-titlebar">
                <span class="titre"><?= htmlspecialchars($textes['musiques_titre']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="liste-musiques">
                <?php if ($erreur !== null) { ?>
                    <!-- Message si la base de données ne répond pas -->
                    <p class="message erreur"><?= htmlspecialchars($erreur) ?></p>
                <?php } elseif (empty($musiques)) { ?>
                    <p class="message"><?= htmlspecialchars($textes['musiques_vide']) ?></p>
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

                        <?php if ($musique->getGenre() !== null) { ?>
                            <span class="chip"><?= htmlspecialchars($musique->getGenre()) ?></span>

                            <?php if (isset($_SESSION['utilisateur_id'])) { ?>
                                <?php $estFavorite = in_array($musique->getId(), $idsFavoris); ?>
                                <?php $libelleCoeur = $estFavorite ? $textes['galerie_favori_retirer'] : $textes['galerie_favori_ajouter']; ?>

                                <!-- Le cœur : un petit formulaire qui envoie la musique à favori.php -->
                                <form method="post" action="favori.php">
                                    <input type="hidden" name="id_musique" value="<?= $musique->getId() ?>">
                                    <input type="hidden" name="action" value="<?= $estFavorite ? 'retirer' : 'ajouter' ?>">
                                    <button type="submit" class="coeur" title="<?= htmlspecialchars($libelleCoeur) ?>" aria-label="<?= htmlspecialchars($libelleCoeur) ?>">
                                        <svg viewBox="0 0 24 24" fill="<?= $estFavorite ? '#e11d48' : 'none' ?>" stroke="#e11d48" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                        </svg>
                                    </button>
                                </form>
                            <?php } ?>

                        <?php } ?>
                        <a href="index.php?id=<?= htmlspecialchars($musique->getId()) ?>" class="gel-btn sm"><?= htmlspecialchars($textes['musiques_ecouter']) ?></a>
                    </div>
                <?php } ?>
            </div>
        </section>

        <!-- Colonne de droite : le lecteur YouTube -->
        <?php if ($musiqueChoisie !== null) { ?>
            <section class="aero-window">
                <div class="aero-titlebar">
                    <span class="titre">YouTube</span>
                    <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
                </div>

                <div class="fenetre-corps">
                    <iframe
                        class="lecteur"
                        src="https://www.youtube.com/embed/<?= htmlspecialchars($musiqueChoisie->getLien()) ?>"
                        title="<?= htmlspecialchars($musiqueChoisie->getTitre()) ?>"
                        allowfullscreen>
                    </iframe>
                    <p><b><?= htmlspecialchars($musiqueChoisie->getTitre()) ?></b></p>
                    <p class="texte-doux"><?= htmlspecialchars($musiqueChoisie->getArtiste()) ?></p>
                </div>
            </section>
        <?php } ?>
    </main>

    <?php require __DIR__ . '/../../components/footer.php'; ?>
</body>

</html>
