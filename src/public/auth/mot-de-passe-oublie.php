<?php

session_start();

require __DIR__ . '/../../utils/autoloader.php';

require_once __DIR__ . '/../../utils/langue.php';

use Utilisateurs\UtilisateursManager;
use Mail\Courriel;

$title = $textes['onglet_oublie'];

$racine = '../';

$page = 'oublie';

// Par défaut : aucune erreur, pas de message de succès, champ e-mail vide
$erreurs = [];

$succes = null;

$email = '';

// On traite le formulaire seulement s'il a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    try {
        // L'adresse doit avoir la forme d'un e-mail
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('erreur_email_invalide');
        }

        $utilisateursManager = new UtilisateursManager();

        // On cherche le compte qui a cette adresse
        $utilisateur = $utilisateursManager->getUtilisateurParEmail($email);

        // On envoie le mail seulement si le compte existe
        if ($utilisateur !== null) {
            $token = $utilisateursManager->creerTokenReinitialisation($utilisateur->getId());

            $courriel = new Courriel();
            $lien = $courriel->getUrlSite() . '/auth/reinitialiser.php?token=' . $token;

            $corps = '<p>' . htmlspecialchars($textes['mail_bonjour']) . ' ' . htmlspecialchars($utilisateur->getPseudo()) . ',</p>'
                . '<p>' . htmlspecialchars($textes['mail_reinit_texte']) . '</p>'
                . '<p><a href="' . htmlspecialchars($lien) . '">' . htmlspecialchars($textes['mail_reinit_lien']) . '</a></p>';

            $courriel->envoyer($email, $textes['mail_reinit_sujet'], $corps);
        }

        // Même message dans tous les cas : on ne révèle pas si l'adresse a un compte
        $succes = $textes['oublie_succes'];

        $email = '';
    } catch (Exception $e) {
        // Le message de l'exception est le nom d'une clé de traduction
        $cle = $e->getMessage();

        if (isset($textes[$cle])) {
            $erreurs[] = $textes[$cle];
        } else {
            // Autre problème (par exemple la base de données ou l'envoi du mail) : message général
            $erreurs[] = $textes['erreur_generale'];
        }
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
                <span class="titre"><?= htmlspecialchars($textes['oublie_titre']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="fenetre-corps">
                <h1><?= htmlspecialchars($textes['oublie_h1']) ?></h1>

                <p><?= htmlspecialchars($textes['oublie_explication']) ?></p>

                <!-- Message de succès -->
                <?php if ($succes !== null) { ?>
                    <p class="message succes"><?= htmlspecialchars($succes) ?></p>
                <?php } ?>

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

                <form action="mot-de-passe-oublie.php" method="POST" class="formulaire">
                    <label for="email"><?= htmlspecialchars($textes['champ_email']) ?></label>
                    <input type="email" id="email" name="email" class="aero-input" value="<?= htmlspecialchars($email) ?>" required>

                    <button type="submit" class="gel-btn"><?= htmlspecialchars($textes['oublie_bouton']) ?></button>
                </form>

                <p><a href="connexion.php"><?= htmlspecialchars($textes['oublie_retour']) ?></a></p>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../../components/footer.php'; ?>
</body>

</html>
