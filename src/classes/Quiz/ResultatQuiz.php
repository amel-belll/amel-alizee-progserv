<?php

namespace Quiz;

class ResultatQuiz {
    private \DateTime $date;
    private int $idQuiz;
    private string $titreQuiz;
    private string $nomAesthetic;
    private ?string $imageAesthetic;
    private ?string $titreQuizEn;
    private ?string $nomAestheticEn;

    public function __construct(\DateTime $date, int $idQuiz, string $titreQuiz, string $nomAesthetic, ?string $imageAesthetic, ?string $titreQuizEn = null, ?string $nomAestheticEn = null) {
        $this->date = $date;
        $this->idQuiz = $idQuiz;
        $this->titreQuiz = $titreQuiz;
        $this->nomAesthetic = $nomAesthetic;
        $this->imageAesthetic = $imageAesthetic;
        $this->titreQuizEn = $titreQuizEn;
        $this->nomAestheticEn = $nomAestheticEn;
    }

    public function getDate(): \DateTime {
        return $this->date;
    }

    public function getIdQuiz(): int {
        return $this->idQuiz;
    }

    public function getTitreQuiz(): string {
        return $this->titreQuiz;
    }

    public function getNomAesthetic(): string {
        return $this->nomAesthetic;
    }

    public function getImageAesthetic(): ?string {
        return $this->imageAesthetic;
    }

    // Le titre du quiz dans la langue demandée (le français s'il n'y a pas de traduction)
    public function getTitreQuizTraduit(string $langue): string {
        if ($langue === 'en' && $this->titreQuizEn !== null && $this->titreQuizEn !== '') {
            return $this->titreQuizEn;
        }

        return $this->titreQuiz;
    }

    // Le nom de l'aesthetic dans la langue demandée (le français s'il n'y a pas de traduction)
    public function getNomAestheticTraduit(string $langue): string {
        if ($langue === 'en' && $this->nomAestheticEn !== null && $this->nomAestheticEn !== '') {
            return $this->nomAestheticEn;
        }

        return $this->nomAesthetic;
    }
}
