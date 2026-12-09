<?php

namespace Utilisateurs;

use Database;
use Exception;

class UtilisateursManager {
    private Database $database;

    public function __construct() {
        $this->database = new Database();
    }

    // Vérifie si un pseudo est déjà utilisé
    public function pseudoExiste(string $pseudo): bool {
        $sql = "SELECT id FROM utilisateur WHERE pseudo = :pseudo";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':pseudo', $pseudo);
        $stmt->execute();

        $ligne = $stmt->fetch();

        return $ligne !== false;
    }

    // Vérifie si un e-mail est déjà utilisé
    public function emailExiste(string $email): bool {
        $sql = "SELECT id FROM utilisateur WHERE email = :email";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        $ligne = $stmt->fetch();

        return $ligne !== false;
    }
    // Vérifie les données de l'inscription.
    // Si une donnée est invalide, on lance une exception avec le nom de la clé de traduction.
    public function validerInscription(string $pseudo, string $email, string $motDePasse, string $confirmation): void {
        if (strlen($pseudo) < 3 || strlen($pseudo) > 30) {
            throw new Exception('erreur_pseudo_longueur');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('erreur_email_invalide');
        }

        // La colonne email de la base est un VARCHAR(150)
        if (strlen($email) > 150) {
            throw new Exception('erreur_email_longueur');
        }

        if (strlen($motDePasse) < 8) {
            throw new Exception('erreur_mot_de_passe_longueur');
        }

        // Les deux mots de passe doivent être identiques
        if ($motDePasse !== $confirmation) {
            throw new Exception('erreur_mots_de_passe_differents');
        }

        if ($this->pseudoExiste($pseudo)) {
            throw new Exception('erreur_pseudo_utilise');
        }

        if ($this->emailExiste($email)) {
            throw new Exception('erreur_email_utilise');
        }
    }

    // Vérifie les données de la connexion
    public function validerConnexion(string $email, string $motDePasse): void {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('erreur_email_invalide');
        }

        if (empty($motDePasse)) {
            throw new Exception('erreur_mot_de_passe_obligatoire');
        }
    }

    // Ajoute un nouvel utilisateur (le mot de passe doit déjà être haché)
    // et retourne le jeton de validation à envoyer par e-mail
    public function addUtilisateur(string $pseudo, string $email, string $motDePasseHache): string {
        // Jeton secret et impossible à deviner : 32 octets aléatoires écrits en hexadécimal (64 caractères)
        $token = bin2hex(random_bytes(32));

        $sql = "INSERT INTO utilisateur (pseudo, email, mot_de_passe, token_validation, date_creation)
                VALUES (:pseudo, :email, :mot_de_passe, :token, NOW())";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':pseudo', $pseudo);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':mot_de_passe', $motDePasseHache);
        $stmt->bindValue(':token', $token);
        $stmt->execute();

        return $token;
    }
    // Récupère un utilisateur à partir de son e-mail (ou null s'il n'existe pas)
    public function getUtilisateurParEmail(string $email): ?Utilisateur {
        $sql = "SELECT * FROM utilisateur WHERE email = :email";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return new Utilisateur(
            $ligne['id'],
            $ligne['pseudo'],
            $ligne['email'],
            $ligne['mot_de_passe'],
            $ligne['role'],
            (bool) $ligne['est_valide']
        );
    }

    // Récupère un utilisateur à partir de son id (avec son humeur, sa description et son avatar)
    public function getUtilisateurParId(int $id): ?Utilisateur {
        $sql = "SELECT * FROM utilisateur WHERE id = :id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return new Utilisateur(
            $ligne['id'],
            $ligne['pseudo'],
            $ligne['email'],
            $ligne['mot_de_passe'],
            $ligne['role'],
            (bool) $ligne['est_valide'],
            $ligne['humeur'],
            $ligne['description'],
            $ligne['avatar']
        );
    }

    // La liste des Mii qu'on peut choisir : mi-1.png à mi-22.png
    public function getAvatarsDisponibles(): array {
        $avatars = [];

        for ($i = 1; $i <= 22; $i++) {
            $avatars[] = 'mi-' . $i . '.png';
        }

        return $avatars;
    }

    // Vérifie si un pseudo est déjà pris par QUELQU'UN D'AUTRE
    public function pseudoExistePourAutre(string $pseudo, int $idUtilisateur): bool {
        $sql = "SELECT id FROM utilisateur WHERE pseudo = :pseudo AND id != :id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':pseudo', $pseudo);
        $stmt->bindValue(':id', $idUtilisateur);
        $stmt->execute();

        return $stmt->fetch() !== false;
    }

    // Vérifie les données du profil (lance une exception avec une clé de traduction)
    public function validerProfil(int $idUtilisateur, string $pseudo, string $humeur, string $description, string $avatar): void {
        if (strlen($pseudo) < 3 || strlen($pseudo) > 30) {
            throw new Exception('erreur_pseudo_longueur');
        }

        if ($this->pseudoExistePourAutre($pseudo, $idUtilisateur)) {
            throw new Exception('erreur_pseudo_utilise');
        }

        if (strlen($humeur) > 150) {
            throw new Exception('erreur_humeur_longueur');
        }

        if (strlen($description) > 1000) {
            throw new Exception('erreur_description_longueur');
        }

        // L'avatar doit faire partie de la liste (comme les catégories des articles)
        if (!in_array($avatar, $this->getAvatarsDisponibles())) {
            throw new Exception('erreur_avatar_invalide');
        }
    }

    // Enregistre les modifications du profil
    public function updateProfil(int $idUtilisateur, string $pseudo, ?string $humeur, ?string $description, string $avatar): void {
        $sql = "UPDATE utilisateur
                SET pseudo = :pseudo, humeur = :humeur, description = :description, avatar = :avatar
                WHERE id = :id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':pseudo', $pseudo);
        $stmt->bindValue(':humeur', $humeur);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':avatar', $avatar);
        $stmt->bindValue(':id', $idUtilisateur);
        $stmt->execute();
    }

    // Supprime un compte et tout ce qui lui est lié
    public function removeUtilisateur(int $idUtilisateur): void {
        $pdo = $this->database->getPdo();

        // Un compte qui a écrit des articles ne peut pas être supprimé (les articles en ont besoin)
        $stmt = $pdo->prepare("SELECT id FROM article WHERE id_auteur = :id");
        $stmt->bindValue(':id', $idUtilisateur);
        $stmt->execute();

        if ($stmt->fetch() !== false) {
            throw new Exception('erreur_suppression_auteur');
        }

        // Les favoris et les résultats de quiz
        $stmt = $pdo->prepare("DELETE FROM musique_favorite WHERE id_utilisateur = :id");
        $stmt->bindValue(':id', $idUtilisateur);
        $stmt->execute();

        $stmt = $pdo->prepare("DELETE FROM image_favorite WHERE id_utilisateur = :id");
        $stmt->bindValue(':id', $idUtilisateur);
        $stmt->execute();

        $stmt = $pdo->prepare("DELETE FROM resultat_quiz WHERE id_utilisateur = :id");
        $stmt->bindValue(':id', $idUtilisateur);
        $stmt->execute();

        // Enfin, le compte
        $stmt = $pdo->prepare("DELETE FROM utilisateur WHERE id = :id");
        $stmt->bindValue(':id', $idUtilisateur);
        $stmt->execute();
    }

    // Valide le compte qui a ce jeton. Retourne true si un compte a été validé.
    public function validerCompte(string $token): bool {
        $sql = "UPDATE utilisateur
                SET est_valide = TRUE, token_validation = NULL
                WHERE token_validation = :token";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':token', $token);
        $stmt->execute();

        // rowCount() : nombre de lignes modifiées (0 si le jeton n'existe pas)
        return $stmt->rowCount() > 0;
    }

    // Crée un jeton de réinitialisation valable 1 heure et retourne ce jeton (à envoyer par e-mail)
    public function creerTokenReinitialisation(int $idUtilisateur): string {
        // Même méthode que pour la validation : 64 caractères impossibles à deviner
        $token = bin2hex(random_bytes(32));

        // DATE_ADD(NOW(), INTERVAL 1 HOUR) : "maintenant + 1 heure", calculé par MariaDB
        $sql = "UPDATE utilisateur
                SET token_reinitialisation = :token,
                    date_expiration_token = DATE_ADD(NOW(), INTERVAL 1 HOUR)
                WHERE id = :id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':token', $token);
        $stmt->bindValue(':id', $idUtilisateur);
        $stmt->execute();

        return $token;
    }

    // Cherche le compte qui a ce jeton, si le jeton n'a pas expiré (retourne null sinon)
    public function getIdParTokenReinitialisation(string $token): ?int {
        $sql = "SELECT id FROM utilisateur
                WHERE token_reinitialisation = :token
                AND date_expiration_token > NOW()";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':token', $token);
        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return (int) $ligne['id'];
    }

    // Vérifie le nouveau mot de passe (lance une exception avec une clé de traduction)
    public function validerNouveauMotDePasse(string $motDePasse, string $confirmation): void {
        if (strlen($motDePasse) < 8) {
            throw new Exception('erreur_mot_de_passe_longueur');
        }

        if ($motDePasse !== $confirmation) {
            throw new Exception('erreur_mots_de_passe_differents');
        }
    }

    // Enregistre le nouveau mot de passe (déjà haché) et supprime le jeton : le lien ne marche qu'une fois
    public function reinitialiserMotDePasse(int $idUtilisateur, string $motDePasseHache): void {
        $sql = "UPDATE utilisateur
                SET mot_de_passe = :mot_de_passe,
                    token_reinitialisation = NULL,
                    date_expiration_token = NULL
                WHERE id = :id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':mot_de_passe', $motDePasseHache);
        $stmt->bindValue(':id', $idUtilisateur);
        $stmt->execute();
    }

    // Les rôles qu'on peut donner à un compte (liste blanche)
    public function getRolesDisponibles(): array {
        return ['membre', 'admin'];
    }

    // La liste de tous les utilisateurs (avec leur date d'inscription), triés par pseudo
    public function getUtilisateurs(): array {
        $sql = "SELECT * FROM utilisateur ORDER BY pseudo";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->execute();

        $utilisateurs = [];

        foreach ($stmt->fetchAll() as $ligne) {
            $utilisateurs[] = new Utilisateur(
                $ligne['id'],
                $ligne['pseudo'],
                $ligne['email'],
                $ligne['mot_de_passe'],
                $ligne['role'],
                (bool) $ligne['est_valide'],
                $ligne['humeur'],
                $ligne['description'],
                $ligne['avatar'],
                new \DateTime($ligne['date_creation'])
            );
        }

        return $utilisateurs;
    }

    // Vérifie un changement de rôle (lance une exception avec une clé de traduction)
    // $idAdmin : l'id de l'admin connecté, qui ne peut pas changer son propre rôle
    public function validerChangementRole(int $idUtilisateur, string $role, int $idAdmin): void {
        if (!in_array($role, $this->getRolesDisponibles())) {
            throw new Exception('erreur_role_invalide');
        }

        if ($idUtilisateur === $idAdmin) {
            throw new Exception('erreur_role_propre');
        }

        if ($this->getUtilisateurParId($idUtilisateur) === null) {
            throw new Exception('erreur_utilisateur_introuvable');
        }
    }

    // Change le rôle d'un utilisateur
    public function updateRole(int $idUtilisateur, string $role): void {
        $sql = "UPDATE utilisateur SET role = :role WHERE id = :id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':role', $role);
        $stmt->bindValue(':id', $idUtilisateur);
        $stmt->execute();
    }
}
