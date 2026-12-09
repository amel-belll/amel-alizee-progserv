<?php

namespace Utilisateurs;

class Utilisateur {
    private int $id;
    private string $pseudo;
    private string $email;
    private string $motDePasse;
    private string $role;
    private bool $estValide;
    private ?string $humeur;
    private ?string $description;
    private ?string $avatar;
    private ?\DateTime $dateCreation;

    // Les 4 derniers paramètres ont une valeur par défaut (null) :
    // les endroits qui créent un Utilisateur sans eux continuent de fonctionner
    public function __construct(int $id, string $pseudo, string $email, string $motDePasse, string $role, bool $estValide, ?string $humeur = null, ?string $description = null, ?string $avatar = null, ?\DateTime $dateCreation = null) {
        $this->id = $id;
        $this->pseudo = $pseudo;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->role = $role;
        $this->estValide = $estValide;
        $this->humeur = $humeur;
        $this->description = $description;
        $this->avatar = $avatar;
        $this->dateCreation = $dateCreation;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getPseudo(): string {
        return $this->pseudo;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getMotDePasse(): string {
        return $this->motDePasse;
    }

    public function getRole(): string {
        return $this->role;
    }

    public function getEstValide(): bool {
        return $this->estValide;
    }

    public function getHumeur(): ?string {
        return $this->humeur;
    }

    public function getDescription(): ?string {
        return $this->description;
    }

    // Le fichier du Mii choisi (le premier Mii par défaut)
    public function getAvatar(): string {
        return $this->avatar ?? 'mi-1.png';
    }

    // La date d'inscription (null si elle n'a pas été chargée)
    public function getDateCreation(): ?\DateTime {
        return $this->dateCreation;
    }
}
