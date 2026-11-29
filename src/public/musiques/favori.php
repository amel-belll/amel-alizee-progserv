<?php
session_start();

require __DIR__ . '/../../utils/autoloader.php';
require_once __DIR__ . '/../../utils/roles.php';

use Musiques\MusiquesManager;

$racine = '../';

// Il faut être connecté pour mettre une musique en favori
exigerConnexion($racine);

// Par défaut, on retourne à la page des musiques
$retour = 'index.php';

// Cette page n'accepte que le formulaire du cœur (méthode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_musique']) && isset($_POST['action'])) {
    $idMusique = (int) $_POST['id_musique'];
    $idUtilisateur = (int) $_SESSION['utilisateur_id'];

    // On revient sur la musique qu'on écoutait
    $retour = 'index.php?id=' . $idMusique;

    // La page « Mes musiques » demande à y revenir après l'action
    if (isset($_POST['retour']) && $_POST['retour'] === 'mes-musiques') {
        $retour = '../membre/mes-musiques.php';
    }

    try {
        $musiquesManager = new MusiquesManager();

        if ($_POST['action'] === 'ajouter') {
            $musiquesManager->addFavori($idUtilisateur, $idMusique);
        }

        if ($_POST['action'] === 'retirer') {
            $musiquesManager->removeFavori($idUtilisateur, $idMusique);
        }
    } catch (Exception $e) {
        // En cas de problème avec la base, on revient simplement à la page
    }
}

// Retour à la page d'où vient le clic
header('Location: ' . $retour);
exit;
