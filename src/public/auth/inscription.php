<?php

session_start();

require __DIR__ . '/../../utils/autoloader.php';

require_once __DIR__ . '/../../utils/langue.php';

use Utilisateurs\UtilisateursManager;
use Mail\Courriel;

$title = $textes['onglet_inscription'];

$racine = '../';

$page = 'inscription';

// Par défaut : aucune erreur, pas de message de succès, champs vides

$erreurs = [];

$succes = null;

$pseudo = '';

$email = '';

// On traite le formulaire seulement s'il a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire (trim enlève les espaces au début et à la fin)
    $pseudo = trim($_POST['pseudo']);
    $email = trim($_POST['email']);
    $motDePasse = $_POST['mot_de_passe'];
    $confirmation = $_POST['confirmation'];

    try {
        $utilisateursManager = new UtilisateursManager();

        // Validation côté serveur : lance une exception si une donnée est invalide
        $utilisateursManager->validerInscription($pseudo, $email, $motDePasse, $confirmation);

        // Tout est bon : on hache le mot de passe et on enregistre
        $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);
        $token = $utilisateursManager->addUtilisateur($pseudo, $email, $motDePasseHache);

        // Envoi de l'e-mail avec le lien de validation
        $courriel = new Courriel();
        $lien = $courriel->getUrlSite() . '/auth/valider.php?token=' . $token;

        $corps = '<p>' . htmlspecialchars($textes['mail_bonjour']) . ' ' . htmlspecialchars($pseudo) . ',</p>'
            . '<p>' . htmlspecialchars($textes['mail_validation_texte']) . '</p>'
            . '<p><a href="' . htmlspecialchars($lien) . '">' . htmlspecialchars($textes['mail_validation_lien']) . '</a></p>';

        $courriel->envoyer($email, $textes['mail_validation_sujet'], $corps);

        $succes = $textes['inscription_succes'];

        // On vide les champs du formulaire
        $pseudo = '';
        $email = '';
    } catch (Exception $e) {
        // Le message de l'exception est le nom d'une clé de traduction
        $cle = $e->getMessage();

        if (isset($textes[$cle])) {
            $erreurs[] = $textes[$cle];
        } else {
            // Autre problème (par exemple la base de données) : message général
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
                <span class="titre"><?= htmlspecialchars($textes['inscription_titre']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="fenetre-corps">
                <h1><?= htmlspecialchars($textes['inscription_h1']) ?></h1>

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

                <form action="inscription.php" method="POST" class="formulaire">
                    <label for="pseudo"><?= htmlspecialchars($textes['champ_pseudo']) ?></label>
                    <input type="text" id="pseudo" name="pseudo" class="aero-input" value="<?= htmlspecialchars($pseudo) ?>" required minlength="3" maxlength="30">

                    <label for="email"><?= htmlspecialchars($textes['champ_email']) ?></label>
                    <input type="email" id="email" name="email" class="aero-input" value="<?= htmlspecialchars($email) ?>" required maxlength="150" autocomplete="email">

                    <label for="mot_de_passe"><?= htmlspecialchars($textes['champ_mot_de_passe']) ?></label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" class="aero-input" required minlength="8" autocomplete="new-password">
                    <p class="texte-doux petit"><?= htmlspecialchars($textes['champ_mot_de_passe_aide']) ?></p>

                    <label for="confirmation"><?= htmlspecialchars($textes['champ_confirmation_mot_de_passe']) ?></label>
                    <input type="password" id="confirmation" name="confirmation" class="aero-input" required minlength="8" autocomplete="new-password">

                    <button type="submit" class="gel-btn green"><?= htmlspecialchars($textes['inscription_bouton']) ?></button>
                </form>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../../components/footer.php'; ?>
</body>

</html>
