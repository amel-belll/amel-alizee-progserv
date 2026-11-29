<?php
session_start();

require __DIR__ . '/../../utils/autoloader.php';
require_once __DIR__ . '/../../utils/roles.php';

use Images\ImagesManager;

$racine = '../';

// Il faut être connecté pour liker une image
exigerConnexion($racine);

// Par défaut, on retourne à la galerie
$retour = 'index.php';

// Cette page n'accepte que le formulaire du cœur (méthode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_image']) && isset($_POST['action'])) {
    $idImage = (int) $_POST['id_image'];
    $idUtilisateur = (int) $_SESSION['utilisateur_id'];

    // La page « Mes images » demande à y revenir après l'action
    if (isset($_POST['retour']) && $_POST['retour'] === 'mes-images') {
        $retour = '../membre/mes-images.php';
    }

    try {
        $imagesManager = new ImagesManager();

        if ($_POST['action'] === 'ajouter') {
            $imagesManager->addFavori($idUtilisateur, $idImage);
        }

        if ($_POST['action'] === 'retirer') {
            $imagesManager->removeFavori($idUtilisateur, $idImage);
        }
    } catch (Exception $e) {
        // En cas de problème avec la base, on revient simplement à la page
    }
}

// Retour à la page d'où vient le clic
header('Location: ' . $retour);
exit;
