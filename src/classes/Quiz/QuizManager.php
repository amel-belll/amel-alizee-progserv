<?php

namespace Quiz;

require_once __DIR__ . '/../../utils/autoloader.php';

use Database;
use Exception;

class QuizManager {
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    public function getQuiz(): array {
        // Définition de la requête SQL pour récupérer tous les quiz
        $sql = "SELECT id, titre, description, image, titre_en, description_en
                FROM quiz
                ORDER BY id DESC";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de tous les quiz
        $lignes = $stmt->fetchAll();

        // Transformation de chaque ligne en objet Quiz
        $quizListe = [];

        foreach ($lignes as $ligne) {
            $quizListe[] = new Quiz(
                $ligne['id'],
                $ligne['titre'],
                $ligne['description'],
                $ligne['image'],
                $ligne['titre_en'],
                $ligne['description_en']
            );
        }

        // Retour de tous les quiz
        return $quizListe;
    }
    // Récupère un seul quiz à partir de son id (ou null s'il n'existe pas)
    public function getQuizParId(int $id): ?Quiz {
        $sql = "SELECT id, titre, description, image, titre_en, description_en
                FROM quiz
                WHERE id = :id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return new Quiz(
            $ligne['id'],
            $ligne['titre'],
            $ligne['description'],
            $ligne['image'],
            $ligne['titre_en'],
            $ligne['description_en']
        );
    }
    // Récupère les questions d'un quiz, chacune avec ses réponses
    public function getQuestions(int $idQuiz): array {
        // 1. Les questions du quiz, dans l'ordre
        $sql = "SELECT id, texte, texte_en
                FROM question
                WHERE id_quiz = :id_quiz
                ORDER BY ordre";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':id_quiz', $idQuiz);
        $stmt->execute();

        $lignesQuestions = $stmt->fetchAll();

        // 2. Pour chaque question, on va chercher ses réponses
        $sqlReponses = "SELECT id, texte, id_aesthetic, texte_en
                        FROM reponse
                        WHERE id_question = :id_question";

        $stmtReponses = $this->database->getPdo()->prepare($sqlReponses);

        $questions = [];

        foreach ($lignesQuestions as $ligneQuestion) {
            $stmtReponses->bindValue(':id_question', $ligneQuestion['id']);
            $stmtReponses->execute();

            $lignesReponses = $stmtReponses->fetchAll();

            // Transformation de chaque ligne en objet Reponse
            $reponses = [];

            foreach ($lignesReponses as $ligneReponse) {
                $reponses[] = new Reponse(
                    $ligneReponse['id'],
                    $ligneReponse['texte'],
                    $ligneReponse['id_aesthetic'],
                    $ligneReponse['texte_en']
                );
            }

            // Création de la question avec sa liste de réponses
            $questions[] = new Question(
                $ligneQuestion['id'],
                $ligneQuestion['texte'],
                $reponses,
                $ligneQuestion['texte_en']
            );
        }

        return $questions;
    }
    // Récupère un aesthetic à partir de son id (ou null s'il n'existe pas)
    public function getAesthetic(int $id): ?Aesthetic {
        $sql = "SELECT id, nom, description, image, nom_en, description_en
                FROM aesthetic
                WHERE id = :id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return new Aesthetic(
            $ligne['id'],
            $ligne['nom'],
            $ligne['description'],
            $ligne['image'],
            $ligne['nom_en'],
            $ligne['description_en']
        );
    }

    // Enregistre le résultat d'un quiz pour un utilisateur
    public function addResultat(int $idUtilisateur, int $idQuiz, int $idAesthetic): void {
        $sql = "INSERT INTO resultat_quiz (date, id_utilisateur, id_quiz, id_aesthetic)
                VALUES (NOW(), :id_utilisateur, :id_quiz, :id_aesthetic)";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':id_utilisateur', $idUtilisateur);
        $stmt->bindValue(':id_quiz', $idQuiz);
        $stmt->bindValue(':id_aesthetic', $idAesthetic);
        $stmt->execute();
    }

    // Récupère tous les résultats de quiz d'un utilisateur, du plus récent au plus ancien
    public function getResultatsUtilisateur(int $idUtilisateur): array {
        $sql = "SELECT r.date, q.id AS id_quiz, q.titre AS titre_quiz, q.titre_en AS titre_quiz_en,
                       a.nom AS nom_aesthetic, a.nom_en AS nom_aesthetic_en, a.image AS image_aesthetic
                FROM resultat_quiz r
                JOIN quiz q ON r.id_quiz = q.id
                JOIN aesthetic a ON r.id_aesthetic = a.id
                WHERE r.id_utilisateur = :id_utilisateur
                ORDER BY r.date DESC";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':id_utilisateur', $idUtilisateur);
        $stmt->execute();

        $lignes = $stmt->fetchAll();

        $resultats = [];

        foreach ($lignes as $ligne) {
            $resultats[] = new ResultatQuiz(
                new \DateTime($ligne['date']),
                $ligne['id_quiz'],
                $ligne['titre_quiz'],
                $ligne['nom_aesthetic'],
                $ligne['image_aesthetic'],
                $ligne['titre_quiz_en'],
                $ligne['nom_aesthetic_en']
            );
        }

        return $resultats;
    }

    // Supprime un quiz et tout ce qui lui est lié
    public function removeQuiz(int $id): void {
        $pdo = $this->database->getPdo();

        // 1. Les réponses des questions de ce quiz
        $stmt = $pdo->prepare("DELETE FROM reponse WHERE id_question IN (SELECT id FROM question WHERE id_quiz = :id)");
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        // 2. Les questions du quiz
        $stmt = $pdo->prepare("DELETE FROM question WHERE id_quiz = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        // 3. Les résultats enregistrés pour ce quiz
        $stmt = $pdo->prepare("DELETE FROM resultat_quiz WHERE id_quiz = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        // 4. Les aesthetics du quiz
        $stmt = $pdo->prepare("DELETE FROM aesthetic WHERE id_quiz = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        // 5. Enfin, le quiz lui-même
        $stmt = $pdo->prepare("DELETE FROM quiz WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
    }

    // Vérifie les données d'un quiz (lance une exception avec une clé de traduction)
    public function validerQuiz(string $titre): void {
        if (strlen($titre) < 3 || strlen($titre) > 255) {
            throw new Exception('erreur_titre_longueur');
        }
    }

    // Ajoute un nouveau quiz (le titre et la description en anglais sont facultatifs)
    public function addQuiz(string $titre, ?string $description, ?string $image, ?string $titreEn = null, ?string $descriptionEn = null): void {
        $sql = "INSERT INTO quiz (titre, description, image, titre_en, description_en)
                VALUES (:titre, :description, :image, :titre_en, :description_en)";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':titre', $titre);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':image', $image);
        $stmt->bindValue(':titre_en', $titreEn);
        $stmt->bindValue(':description_en', $descriptionEn);
        $stmt->execute();
    }

    // Modifie un quiz existant
    public function updateQuiz(int $id, string $titre, ?string $description, ?string $image, ?string $titreEn = null, ?string $descriptionEn = null): void {
        $sql = "UPDATE quiz
                SET titre = :titre, description = :description, image = :image,
                    titre_en = :titre_en, description_en = :description_en
                WHERE id = :id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':titre', $titre);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':image', $image);
        $stmt->bindValue(':titre_en', $titreEn);
        $stmt->bindValue(':description_en', $descriptionEn);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
    }

    // Récupère tous les aesthetics d'un quiz
    public function getAesthetics(int $idQuiz): array {
        $sql = "SELECT id, nom, description, image, nom_en, description_en
                FROM aesthetic
                WHERE id_quiz = :id_quiz
                ORDER BY id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':id_quiz', $idQuiz);
        $stmt->execute();

        $lignes = $stmt->fetchAll();

        $aesthetics = [];

        foreach ($lignes as $ligne) {
            $aesthetics[] = new Aesthetic(
                $ligne['id'],
                $ligne['nom'],
                $ligne['description'],
                $ligne['image'],
                $ligne['nom_en'],
                $ligne['description_en']
            );
        }

        return $aesthetics;
    }

    // Vérifie le nom d'un aesthetic
    public function validerAesthetic(string $nom): void {
        if (strlen($nom) < 2 || strlen($nom) > 100) {
            throw new Exception('erreur_nom_aesthetic');
        }
    }

    // Ajoute un aesthetic à un quiz (le nom et la description en anglais sont facultatifs)
    public function addAesthetic(int $idQuiz, string $nom, ?string $description, ?string $image, ?string $nomEn = null, ?string $descriptionEn = null): void {
        $sql = "INSERT INTO aesthetic (nom, description, image, id_quiz, nom_en, description_en)
                VALUES (:nom, :description, :image, :id_quiz, :nom_en, :description_en)";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':image', $image);
        $stmt->bindValue(':id_quiz', $idQuiz);
        $stmt->bindValue(':nom_en', $nomEn);
        $stmt->bindValue(':description_en', $descriptionEn);
        $stmt->execute();
    }

    // Modifie un aesthetic (seulement s'il appartient bien à ce quiz)
    public function updateAesthetic(int $id, int $idQuiz, string $nom, ?string $description, ?string $image, ?string $nomEn = null, ?string $descriptionEn = null): void {
        $sql = "UPDATE aesthetic
                SET nom = :nom, description = :description, image = :image,
                    nom_en = :nom_en, description_en = :description_en
                WHERE id = :id AND id_quiz = :id_quiz";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':image', $image);
        $stmt->bindValue(':nom_en', $nomEn);
        $stmt->bindValue(':description_en', $descriptionEn);
        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':id_quiz', $idQuiz);
        $stmt->execute();
    }

    // Supprime un aesthetic et ce qui en dépend (réponses et résultats)
    public function removeAesthetic(int $id): void {
        $pdo = $this->database->getPdo();

        $stmt = $pdo->prepare("DELETE FROM reponse WHERE id_aesthetic = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $stmt = $pdo->prepare("DELETE FROM resultat_quiz WHERE id_aesthetic = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $stmt = $pdo->prepare("DELETE FROM aesthetic WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
    }

    // Récupère une question d'un quiz avec ses réponses (ou null si elle n'existe pas)
    public function getQuestion(int $idQuestion, int $idQuiz): ?Question {
        $pdo = $this->database->getPdo();

        $stmt = $pdo->prepare("SELECT id, texte, texte_en FROM question WHERE id = :id AND id_quiz = :id_quiz");
        $stmt->bindValue(':id', $idQuestion);
        $stmt->bindValue(':id_quiz', $idQuiz);
        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        // Les réponses de cette question
        $stmtReponses = $pdo->prepare("SELECT id, texte, id_aesthetic, texte_en FROM reponse WHERE id_question = :id_question");
        $stmtReponses->bindValue(':id_question', $idQuestion);
        $stmtReponses->execute();

        $reponses = [];

        foreach ($stmtReponses->fetchAll() as $ligneReponse) {
            $reponses[] = new Reponse($ligneReponse['id'], $ligneReponse['texte'], $ligneReponse['id_aesthetic'], $ligneReponse['texte_en']);
        }

        return new Question($ligne['id'], $ligne['texte'], $reponses, $ligne['texte_en']);
    }

    // Vérifie une question et ses réponses
    // $reponses est un tableau [id de l'aesthetic => texte de la réponse]
    public function validerQuestion(string $texte, array $reponses): void {
        if (strlen($texte) < 3 || strlen($texte) > 255) {
            throw new Exception('erreur_texte_question');
        }

        // Il faut au moins 2 réponses remplies
        $nombreReponses = 0;

        foreach ($reponses as $texteReponse) {
            if (trim($texteReponse) !== '') {
                $nombreReponses = $nombreReponses + 1;
            }
        }

        if ($nombreReponses < 2) {
            throw new Exception('erreur_reponses_minimum');
        }
    }

    // Enregistre les réponses d'une question (les réponses vides sont ignorées)
    // $reponses et $reponsesEn sont des tableaux [id de l'aesthetic => texte de la réponse]
    private function addReponses(int $idQuestion, array $reponses, array $reponsesEn): void {
        $stmt = $this->database->getPdo()->prepare(
            "INSERT INTO reponse (texte, id_question, id_aesthetic, texte_en)
             VALUES (:texte, :id_question, :id_aesthetic, :texte_en)"
        );

        foreach ($reponses as $idAesthetic => $texteReponse) {
            if (trim($texteReponse) !== '') {
                // La traduction anglaise de cette réponse : null si elle est vide ou absente
                $texteReponseEn = null;

                if (isset($reponsesEn[$idAesthetic]) && trim($reponsesEn[$idAesthetic]) !== '') {
                    $texteReponseEn = trim($reponsesEn[$idAesthetic]);
                }

                $stmt->bindValue(':texte', trim($texteReponse));
                $stmt->bindValue(':id_question', $idQuestion);
                $stmt->bindValue(':id_aesthetic', (int) $idAesthetic);
                $stmt->bindValue(':texte_en', $texteReponseEn);
                $stmt->execute();
            }
        }
    }

    // Ajoute une question à la fin d'un quiz, avec ses réponses (et leurs traductions anglaises facultatives)
    public function addQuestion(int $idQuiz, string $texte, array $reponses, ?string $texteEn = null, array $reponsesEn = []): void {
        $pdo = $this->database->getPdo();

        // La nouvelle question prend l'ordre suivant (le plus grand + 1)
        $stmt = $pdo->prepare("SELECT MAX(ordre) AS dernier FROM question WHERE id_quiz = :id_quiz");
        $stmt->bindValue(':id_quiz', $idQuiz);
        $stmt->execute();
        $ligne = $stmt->fetch();

        $ordre = 1;

        if ($ligne['dernier'] !== null) {
            $ordre = $ligne['dernier'] + 1;
        }

        $stmt = $pdo->prepare("INSERT INTO question (texte, ordre, id_quiz, texte_en) VALUES (:texte, :ordre, :id_quiz, :texte_en)");
        $stmt->bindValue(':texte', $texte);
        $stmt->bindValue(':ordre', $ordre);
        $stmt->bindValue(':id_quiz', $idQuiz);
        $stmt->bindValue(':texte_en', $texteEn);
        $stmt->execute();

        // L'id de la question qui vient d'être créée
        $idQuestion = (int) $pdo->lastInsertId();

        $this->addReponses($idQuestion, $reponses, $reponsesEn);
    }

    // Modifie une question : nouveau texte, et on remplace toutes ses réponses
    public function updateQuestion(int $idQuestion, int $idQuiz, string $texte, array $reponses, ?string $texteEn = null, array $reponsesEn = []): void {
        $pdo = $this->database->getPdo();

        $stmt = $pdo->prepare("UPDATE question SET texte = :texte, texte_en = :texte_en WHERE id = :id AND id_quiz = :id_quiz");
        $stmt->bindValue(':texte', $texte);
        $stmt->bindValue(':texte_en', $texteEn);
        $stmt->bindValue(':id', $idQuestion);
        $stmt->bindValue(':id_quiz', $idQuiz);
        $stmt->execute();

        // On supprime les anciennes réponses, puis on enregistre les nouvelles
        $stmt = $pdo->prepare("DELETE FROM reponse WHERE id_question = :id");
        $stmt->bindValue(':id', $idQuestion);
        $stmt->execute();

        $this->addReponses($idQuestion, $reponses, $reponsesEn);
    }

    // Supprime une question et ses réponses
    public function removeQuestion(int $idQuestion, int $idQuiz): void {
        $pdo = $this->database->getPdo();

        $stmt = $pdo->prepare("DELETE FROM reponse WHERE id_question = :id");
        $stmt->bindValue(':id', $idQuestion);
        $stmt->execute();

        $stmt = $pdo->prepare("DELETE FROM question WHERE id = :id AND id_quiz = :id_quiz");
        $stmt->bindValue(':id', $idQuestion);
        $stmt->bindValue(':id_quiz', $idQuiz);
        $stmt->execute();
    }
}
