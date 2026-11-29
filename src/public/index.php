<?php
session_start();

require __DIR__ . '/../utils/autoloader.php';
require_once __DIR__ . '/../utils/langue.php';

use Articles\ArticlesManager;
use Musiques\MusiquesManager;
use Quiz\QuizManager;

$title = $textes['onglet_accueil'];
$racine = './';
$page = 'accueil';

// Par défaut : pas d'erreur, pas d'articles, pas de musique ni de quiz à la une
$erreur = null;
$derniersArticles = [];
$musiqueUne = null;
$quizUne = null;

try {
    // Création des Managers (connexion à la base)
    $articlesManager = new ArticlesManager();
    $musiquesManager = new MusiquesManager();
    $quizManager = new QuizManager();

    // Récupération des 3 derniers articles
    $derniersArticles = $articlesManager->getDerniersArticles(3);

    // Musique à la une : la plus récente (la première de la liste), s'il y en a une
    $musiques = $musiquesManager->getMusiques();

    if (!empty($musiques)) {
        // Position de la musique dans la liste (0 = la plus récente), choisie avec les boutons de l'iPod
        $position = 0;

        if (isset($_GET['musique'])) {
            $position = (int) $_GET['musique'];
        }

        // Si la position n'existe pas dans la liste, on revient à la première
        if ($position < 0 || $position >= count($musiques)) {
            $position = 0;
        }

        $musiqueUne = $musiques[$position];

        // Positions précédente et suivante (on fait le tour : après la dernière, on revient à la première)
        $precedente = $position - 1;
        if ($precedente < 0) {
            $precedente = count($musiques) - 1;
        }

        $suivante = $position + 1;
        if ($suivante >= count($musiques)) {
            $suivante = 0;
        }

        // Lecture automatique si on a cliqué sur ▶︎II
        $lecture = isset($_GET['lecture']);
    }

    // Quiz à la une : le plus récent, s'il y en a un
    $quizListe = $quizManager->getQuiz();

    if (!empty($quizListe)) {
        $quizUne = $quizListe[0];
    }
} catch (Exception $e) {
    // Si la base ne répond pas, on garde le message pour l'afficher
    $erreur = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($langue) ?>">

<?php require __DIR__ . '/../components/head.php'; ?>

<body>
    <?php require __DIR__ . '/../components/header.php'; ?>

    <main class="accueil">
        <!-- Fenêtre de bienvenue -->
        <section class="aero-window bienvenue">
            <div class="aero-titlebar">
                <span class="titre"><?= htmlspecialchars($textes['accueil_bienvenue_titre']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="fenetre-corps bienvenue-corps">
                <div>
                    <p class="chip"><?= htmlspecialchars($textes['accueil_chip']) ?></p>
                    <h1><?= htmlspecialchars($textes['accueil_titre_ligne1']) ?><br><span class="vert"><?= htmlspecialchars($textes['accueil_titre_ligne2']) ?></span></h1>
                    <p class="texte-intro"><?= htmlspecialchars($textes['accueil_intro']) ?></p>
                    <a href="articles/" class="gel-btn"><?= htmlspecialchars($textes['accueil_lire_articles']) ?></a>
                    <a href="quiz/" class="gel-btn green"><?= htmlspecialchars($textes['accueil_trouver_aesthetic']) ?></a>
                </div>

                <!-- Les 4 icônes décoratives de la maquette -->
                <div class="icones-bienvenue" aria-hidden="true">
                    <img src="images/icone-utilisateur.png" alt="">
                    <img src="images/icone-objet.png" alt="">
                    <img src="images/icone-3.png" alt="">
                    <img src="images/icone-4.png" alt="">
                </div>
            </div>
        </section>
        <!-- Colonne de gauche : derniers articles, puis quiz à la une -->
        <div class="colonne-gauche">
            <section class="aero-window">
                <div class="aero-titlebar">
                    <span class="titre"><?= htmlspecialchars($textes['accueil_derniers_articles']) ?></span>
                    <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
                </div>

                <div class="fenetre-corps">
                    <?php if ($erreur !== null) { ?>
                        <p class="message erreur"><?= htmlspecialchars($erreur) ?></p>
                    <?php } elseif (empty($derniersArticles)) { ?>
                        <p class="message"><?= htmlspecialchars($textes['accueil_aucun_article']) ?></p>
                    <?php } ?>

                    <div class="grille">
                        <?php foreach ($derniersArticles as $article) { ?>
                            <a href="articles/article.php?id=<?= htmlspecialchars($article->getId()) ?>" class="carte">
                                <div class="carte-image">
                                    <?php if ($article->getImageCouverture() !== null) { ?>
                                        <img src="images/articles/<?= htmlspecialchars($article->getImageCouverture()) ?>" alt="<?= htmlspecialchars($article->getTitreTraduit($langue)) ?>">
                                    <?php } ?>
                                </div>
                                <div class="carte-corps">
                                    <div class="carte-infos">
                                        <span class="chip"><?= htmlspecialchars($textes['categorie_' . $article->getCategorie()]) ?></span>
                                        <?= htmlspecialchars($article->getDatePublication()->format('d.m.Y')) ?>
                                    </div>
                                    <h3><?= htmlspecialchars($article->getTitreTraduit($langue)) ?></h3>
                                </div>
                            </a>
                        <?php } ?>
                    </div>
                </div>
            </section>

            <?php if ($quizUne !== null) { ?>
                <section class="aero-window">
                    <div class="aero-titlebar">
                        <span class="titre"><?= htmlspecialchars($textes['accueil_quiz_une']) ?></span>
                        <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
                    </div>

                    <div class="fenetre-corps">
                        <h3><?= htmlspecialchars($quizUne->getTitreTraduit($langue)) ?></h3>

                        <?php if ($quizUne->getDescriptionTraduite($langue) !== null) { ?>
                            <p class="texte-doux"><?= htmlspecialchars($quizUne->getDescriptionTraduite($langue)) ?></p>
                        <?php } ?>

                        <a href="quiz/jouer.php?id=<?= htmlspecialchars($quizUne->getId()) ?>&recommencer=1" class="gel-btn green sm"><?= htmlspecialchars($textes['accueil_faire_quiz']) ?></a>
                    </div>
                </section>
            <?php } ?>
        </div>

        <!-- Colonne de droite : musique à la une -->
        <div class="colonne-une">
            <?php if ($musiqueUne !== null) { ?>
                <section class="aero-window">
                    <div class="aero-titlebar">
                        <span class="titre"><?= htmlspecialchars($textes['accueil_musique_une']) ?></span>
                        <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
                    </div>

                    <div class="fenetre-corps">
                        <div class="baladeur">
                            <img src="images/baladeur.png" alt="">
                            <iframe
                                class="ecran-baladeur"
                                src="https://www.youtube.com/embed/<?= htmlspecialchars($musiqueUne->getLien()) ?><?= $lecture ? '?autoplay=1' : '' ?>"
                                title="<?= htmlspecialchars($musiqueUne->getTitre()) ?>"
                                allow="autoplay"
                                allowfullscreen>
                            </iframe>

                            <!-- Les boutons de la molette : des liens invisibles posés sur l'image -->
                            <a href="musiques/" class="bouton-ipod menu" title="Menu"></a>
                            <a href="index.php?musique=<?= $precedente ?>" class="bouton-ipod precedent" title="⏮"></a>
                            <a href="index.php?musique=<?= $suivante ?>" class="bouton-ipod suivant" title="⏭"></a>
                            <a href="musiques/index.php?id=<?= $musiqueUne->getId() ?>" class="bouton-ipod centre" title="<?= htmlspecialchars($musiqueUne->getTitre()) ?>"></a>

                            <?php if ($lecture) { ?>
                                <a href="index.php?musique=<?= $position ?>" class="bouton-ipod lecture" title="II"></a>
                            <?php } else { ?>
                                <a href="index.php?musique=<?= $position ?>&lecture=1" class="bouton-ipod lecture" title="▶︎"></a>
                            <?php } ?>
                        </div>
                </section>
            <?php } ?>
        </div>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>
</body>

</html>
