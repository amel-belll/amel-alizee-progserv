<?php

namespace Quiz;

class Reponse {
    private int $id;
    private string $texte;
    private int $idAesthetic;
    private ?string $texteEn;

    public function __construct(int $id, string $texte, int $idAesthetic, ?string $texteEn = null) {
        $this->id = $id;
        $this->texte = $texte;
        $this->idAesthetic = $idAesthetic;
        $this->texteEn = $texteEn;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getTexte(): string {
        return $this->texte;
    }

    public function getIdAesthetic(): int {
        return $this->idAesthetic;
    }

    public function getTexteEn(): ?string {
        return $this->texteEn;
    }

    // Le texte dans la langue demandée (le français s'il n'y a pas de traduction)
    public function getTexteTraduit(string $langue): string {
        if ($langue === 'en' && $this->texteEn !== null && $this->texteEn !== '') {
            return $this->texteEn;
        }

        return $this->texte;
    }
}
