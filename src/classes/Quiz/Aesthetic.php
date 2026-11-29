<?php

namespace Quiz;

class Aesthetic {
    private int $id;
    private string $nom;
    private ?string $description;
    private ?string $image;
    private ?string $nomEn;
    private ?string $descriptionEn;

    public function __construct(int $id, string $nom, ?string $description, ?string $image, ?string $nomEn = null, ?string $descriptionEn = null) {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->image = $image;
        $this->nomEn = $nomEn;
        $this->descriptionEn = $descriptionEn;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getDescription(): ?string {
        return $this->description;
    }

    public function getImage(): ?string {
        return $this->image;
    }

    public function getNomEn(): ?string {
        return $this->nomEn;
    }

    public function getDescriptionEn(): ?string {
        return $this->descriptionEn;
    }

    // Le nom dans la langue demandée (le français s'il n'y a pas de traduction)
    public function getNomTraduit(string $langue): string {
        if ($langue === 'en' && $this->nomEn !== null && $this->nomEn !== '') {
            return $this->nomEn;
        }

        return $this->nom;
    }

    // La description dans la langue demandée (le français s'il n'y a pas de traduction)
    public function getDescriptionTraduite(string $langue): ?string {
        if ($langue === 'en' && $this->descriptionEn !== null && $this->descriptionEn !== '') {
            return $this->descriptionEn;
        }

        return $this->description;
    }
}
