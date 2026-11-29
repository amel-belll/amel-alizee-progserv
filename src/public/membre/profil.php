<?php
session_start();

require __DIR__ . '/../../utils/autoloader.php';
require_once __DIR__ . '/../../utils/langue.php';
require_once __DIR__ . '/../../utils/roles.php';

use Utilisateurs\UtilisateursManager;

$title = $textes['onglet_profil'];
$racine = '../';
$page = 'mon-espace';

// Page réservée aux membres
exigerConnexion($racine);

$idUtilisateur = $_SESSION['utilisateur_id'];

$pseudo = '';
$humeur = '';
$description = '';
$avatar = 'mi-1.png';
$avatars = [];
$erreurs = [];

try {
    $utilisateursManager = new UtilisateursManager();
    $avatars = $utilisateursManager->getAvatarsDisponibles();

    // Le bouton « Supprimer mon compte » a été cliqué
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer_compte'])) {
        $utilisateursManager->removeUtilisateur($idUtilisateur);

        // Déconnexion, puis retour à l'accueil
        $_SESSION = [];
        session_destroy();
        header('Location: ../index.php');
        exit();
    }

    // Le formulaire du profil a été envoyé
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pseudo'])) {
        $pseudo = trim($_POST['pseudo']);
        $humeur = trim($_POST['humeur']);
        $description = trim($_POST['description']);
        $avatar = $_POST['avatar'] ?? '';

        // Validation côté serveur
        $utilisateursManager->validerProfil($idUtilisateur, $pseudo, $humeur, $description, $avatar);

        // Un champ facultatif vide est enregistré comme null
        $humeurAEnregistrer = null;
        $descriptionAEnregistrer = null;

        if ($humeur !== '') {
            $humeurAEnregistrer = $humeur;
        }

        if ($description !== '') {
            $descriptionAEnregistrer = $description;
        }

        $utilisateursManager->updateProfil($idUtilisateur, $pseudo, $humeurAEnregistrer, $descriptionAEnregistrer, $avatar);

        // Le pseudo a peut-être changé : on met la session à jour (pour le menu)
        $_SESSION['pseudo'] = $pseudo;

        header('Location: mon-espace.php?succes=1');
        exit();
    }

    // Première visite : on préremplit avec le profil actuel
    $utilisateur = $utilisateursManager->getUtilisateurParId($idUtilisateur);

    if ($utilisateur !== null) {
        $pseudo = $utilisateur->getPseudo();
        $humeur = $utilisateur->getHumeur() ?? '';
        $description = $utilisateur->getDescription() ?? '';
        $avatar = $utilisateur->getAvatar();
    }
} catch (Exception $e) {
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
        <section class="aero-window quiz-jeu">
            <div class="aero-titlebar">
                <span class="titre"><?= htmlspecialchars($textes['mon_espace_modifier_profil']) ?></span>
                <span class="win-btns" aria-hidden="true"><span class="win-btn">–</span><span class="win-btn">□</span><span class="win-btn close">✕</span></span>
            </div>

            <div class="fenetre-corps">
                <p>
                    <a href="mon-espace.php" class="gel-btn ghost sm"><?= htmlspecialchars($textes['profil_retour']) ?></a>
                </p>

                <?php if (!empty($erreurs)) { ?>
                    <div class="message erreur">
                        <ul>
                            <?php foreach ($erreurs as $erreur) { ?>
                                <li><?= htmlspecialchars($erreur) ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>

                <form action="profil.php" method="POST" class="formulaire">
                    <label for="pseudo"><?= htmlspecialchars($textes['champ_pseudo']) ?></label>
                    <input type="text" id="pseudo" name="pseudo" class="aero-input" value="<?= htmlspecialchars($pseudo) ?>" required minlength="3" maxlength="30">

                    <!-- Choix du Mii : un bouton radio par image -->
                    <p><b><?= htmlspecialchars($textes['champ_avatar']) ?></b></p>
                    <div class="choix-avatars">
                        <?php foreach ($avatars as $fichierAvatar) { ?>
                            <label class="choix-avatar">
                                <input type="radio" name="avatar" value="<?= htmlspecialchars($fichierAvatar) ?>" <?= $fichierAvatar === $avatar ? 'checked' : '' ?> required>
                                <img src="../images/avatars/<?= htmlspecialchars($fichierAvatar) ?>" alt="">
                            </label>
                        <?php } ?>
                    </div>

                    <label for="humeur"><?= htmlspecialchars($textes['champ_humeur']) ?></label>
                    <input type="text" id="humeur" name="humeur" class="aero-input" value="<?= htmlspecialchars($humeur) ?>" maxlength="150">

                    <label for="description"><?= htmlspecialchars($textes['champ_description_profil']) ?></label>
                    <textarea id="description" name="description" class="aero-input" rows="4" maxlength="1000"><?= htmlspecialchars($description) ?></textarea>

                    <div class="quiz-actions">
                        <button type="submit" class="gel-btn green"><?= htmlspecialchars($textes['admin_enregistrer']) ?></button>
                    </div>
                </form>

                <!-- Supprimer son compte : un formulaire à part, avec une confirmation -->
                <form action="profil.php" method="POST" class="profil-actions" onsubmit="return confirm('<?= htmlspecialchars($textes['profil_confirmer_suppression']) ?>');">
                    <input type="hidden" name="supprimer_compte" value="1">
                    <button type="submit" class="gel-btn red sm"><?= htmlspecialchars($textes['profil_supprimer_compte']) ?></button>
                </form>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../../components/footer.php'; ?>
</body>

</html>
