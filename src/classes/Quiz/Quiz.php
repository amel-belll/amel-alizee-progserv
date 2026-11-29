<?php

namespace Quiz;

class Quiz {
    // Propriétés privées pour assurer l'encapsulation
    private int $id;
    private string $titre;
    private ?string $description;
    private ?string $image;
    private ?string $titreEn;
    private ?string $descriptionEn;

    // Constructeur pour initialiser l'objet (les textes anglais sont facultatifs)
    public function __construct(int $id, string $titre, ?string $description, ?string $image, ?string $titreEn = null, ?string $descriptionEn = null) {
        $this->id = $id;
        $this->titre = $titre;
        $this->description = $description;
        $this->image = $image;
        $this->titreEn = $titreEn;
        $this->descriptionEn = $descriptionEn;
    }

    // Getters pour accéder aux propriétés
    public function getId(): int {
        return $this->id;
    }

    public function getTitre(): string {
        return $this->titre;
    }

    public function getDescription(): ?string {
        return $this->description;
    }

    public function getImage(): ?string {
        return $this->image;
    }

    public function getTitreEn(): ?string {
        return $this->titreEn;
    }

    public function getDescriptionEn(): ?string {
        return $this->descriptionEn;
    }

    // Le titre dans la langue demandée (le français s'il n'y a pas de traduction)
    public function getTitreTraduit(string $langue): string {
        if ($langue === 'en' && $this->titreEn !== null && $this->titreEn !== '') {
            return $this->titreEn;
        }

        return $this->titre;
    }

    // La description dans la langue demandée (le français s'il n'y a pas de traduction)
    public function getDescriptionTraduite(string $langue): ?string {
        if ($langue === 'en' && $this->descriptionEn !== null && $this->descriptionEn !== '') {
            return $this->descriptionEn;
        }

        return $this->description;
    }
}
