<?php

session_start();

require __DIR__ . '/../../utils/autoloader.php';

require_once __DIR__ . '/../../utils/langue.php';

use Utilisateurs\UtilisateursManager;

$title = $textes['onglet_reinit'];

$racine = '../';

$page = 'reinitialisation';

// Par défaut : aucune erreur, pas de message de succès
$erreurs = [];

$succes = null;

// Le jeton arrive dans l'URL (lien de l'e-mail), puis dans un champ caché quand on envoie le formulaire
$token = '';

if (isset($_POST['token'])) {
    $token = $_POST['token'];
} elseif (isset($_GET['token'])) {
    $token = $_GET['token'];
}

// Protection : le jeton doit être un texte (pas une liste)
if (!is_string($token)) {
    $token = '';
}

$idUtilisateur = null;

try {
    $utilisateursManager = new UtilisateursManager();

    // On cherche le compte qui a ce jeton (null si le jeton est faux ou expiré)
    $idUtilisateur = $utilisateursManager->getIdParTokenReinitialisation($token);

    // On traite le formulaire seulement s'il a été envoyé et si le lien est valide
    if ($idUtilisateur !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $motDePasse = $_POST['mot_de_passe'];
        $confirmation = $_POST['confirmation'];

        // Validation côté serveur : lance une exception si une donnée est invalide
        $utilisateursManager->validerNouveauMotDePasse($motDePasse, $confirmation);

        // Tout est bon : on hache le mot de passe et on l'enregistre (le jeton est supprimé)
        $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);
        $utilisateursManager->reinitialiserMotDePasse($idUtilisateur, $motDePasseHache);

        $succes = $textes['reinit_succes'];
    }
} catch (Exception $e) {
    // Le message de l'exception est le nom d'une clé de traduction
    $cle = $e->getMessage();

    if (isset($textes[$cle])) {
        $erreurs[] = $textes[$cle];
    } else {
        $erreurs[] = $textes['erreur_generale'];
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
                <span class="titre"><?= htmlspecialchars($textes['reinit_titre']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="fenetre-corps">
                <h1><?= htmlspecialchars($textes['reinit_h1']) ?></h1>

                <!-- Liste des erreurs -->
                <?php if (!empty($erreurs)) { ?>
                    <div class="message erreur">
                        <ul>
                            <?php foreach ($erreurs as $erreur) { ?>
                                <li><?= htmlspecialchars($erreur) ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>

                <?php if ($succes !== null) { ?>

                    <!-- Mot de passe changé -->
                    <p class="message succes"><?= htmlspecialchars($succes) ?></p>

                    <a href="connexion.php" class="gel-btn green"><?= htmlspecialchars($textes['validation_se_connecter']) ?></a>

                <?php } elseif ($idUtilisateur !== null) { ?>

                    <!-- Lien valide : le formulaire -->
                    <form action="reinitialiser.php" method="POST" class="formulaire">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                        <label for="mot_de_passe"><?= htmlspecialchars($textes['champ_nouveau_mot_de_passe']) ?></label>
                        <input type="password" id="mot_de_passe" name="mot_de_passe" class="aero-input" required minlength="8" autocomplete="new-password">
                        <p class="texte-doux petit"><?= htmlspecialchars($textes['champ_mot_de_passe_aide']) ?></p>

                        <label for="confirmation"><?= htmlspecialchars($textes['champ_confirmation_mot_de_passe']) ?></label>
                        <input type="password" id="confirmation" name="confirmation" class="aero-input" required minlength="8" autocomplete="new-password">

                        <button type="submit" class="gel-btn green"><?= htmlspecialchars($textes['reinit_bouton']) ?></button>
                    </form>

                <?php } elseif (empty($erreurs)) { ?>

                    <!-- Lien faux, expiré ou déjà utilisé -->
                    <p class="message erreur"><?= htmlspecialchars($textes['reinit_lien_invalide']) ?></p>

                    <a href="mot-de-passe-oublie.php" class="gel-btn"><?= htmlspecialchars($textes['reinit_nouveau_lien']) ?></a>

                <?php } ?>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../../components/footer.php'; ?>
</body>

</html>
