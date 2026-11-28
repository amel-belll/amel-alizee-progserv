<?php

namespace Articles;

//classe qui décrit ce qu'est un article
class Article {
    // Propriétés privées pour assurer l'encapsulation
    private int $id;
    private string $titre;
    private string $contenu;
    private ?string $imageCouverture;
    private \DateTime $datePublication;
    private string $categorie;
    private string $auteur;
    private ?string $titreEn;
    private ?string $contenuEn;

    // Constructeur pour initialiser l'objet avec new
    public function __construct(int $id, string $titre, string $contenu, ?string $imageCouverture, \DateTime $datePublication, string $categorie, string $auteur, ?string $titreEn = null, ?string $contenuEn = null) {
        $this->id = $id;
        $this->titre = $titre;
        $this->contenu = $contenu;
        $this->imageCouverture = $imageCouverture;
        $this->datePublication = $datePublication;
        $this->categorie = $categorie;
        $this->auteur = $auteur;
        $this->titreEn = $titreEn;
        $this->contenuEn = $contenuEn;
    }

    // Getters pour accéder aux propriétés
    public function getId(): int {
        return $this->id;
    }

    public function getTitre(): string {
        return $this->titre;
    }

    public function getContenu(): string {
        return $this->contenu;
    }

    public function getImageCouverture(): ?string {
        return $this->imageCouverture;
    }

    public function getDatePublication(): \DateTime {
        return $this->datePublication;
    }

    public function getCategorie(): string {
        return $this->categorie;
    }

    public function getAuteur(): string {
        return $this->auteur;
    }

    public function getTitreEn(): ?string {
        return $this->titreEn;
    }

    public function getContenuEn(): ?string {
        return $this->contenuEn;
    }

    // Le titre dans la langue demandée (le français si pas de traduction)
    public function getTitreTraduit(string $langue): string {
        if ($langue === 'en' && $this->titreEn !== null && $this->titreEn !== '') {
            return $this->titreEn;
        }

        return $this->titre;
    }

    // Le contenu dans la langue demandée (le français si pas de traduction)
    public function getContenuTraduit(string $langue): string {
        if ($langue === 'en' && $this->contenuEn !== null && $this->contenuEn !== '') {
            return $this->contenuEn;
        }

        return $this->contenu;
    }
}
