<?php

namespace Quiz;

class Question {
    private int $id;
    private string $texte;
    private array $reponses;
    private ?string $texteEn;

    public function __construct(int $id, string $texte, array $reponses, ?string $texteEn = null) {
        $this->id = $id;
        $this->texte = $texte;
        $this->reponses = $reponses;
        $this->texteEn = $texteEn;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getTexte(): string {
        return $this->texte;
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

    // Renvoie la liste des objets Reponse de cette question
    public function getReponses(): array {
        return $this->reponses;
    }
}
