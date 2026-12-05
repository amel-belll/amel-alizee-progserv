<?php

namespace Mail;

use PHPMailer\PHPMailer\PHPMailer;
use Exception;

class Courriel {
    const MAIL_CONFIGURATION_FILE = __DIR__ . '/../../config/mail.ini';

    private $config;

    public function __construct() {
        // Lecture de la configuration (comme dans Database.php)
        $config = parse_ini_file(self::MAIL_CONFIGURATION_FILE, true);

        if (!$config) {
            throw new Exception("Erreur lors de la lecture du fichier de configuration : " . self::MAIL_CONFIGURATION_FILE);
        }

        $this->config = $config;
    }

    // Adresse du site (pour construire les liens dans les e-mails)
    public function getUrlSite(): string {
        return $this->config['site_url'];
    }

    // Envoie un e-mail en HTML (lance une exception si l'envoi échoue)
    public function envoyer(string $destinataire, string $sujet, string $corpsHtml): void {
        $authentication = filter_var($this->config['authentication'], FILTER_VALIDATE_BOOLEAN);

        // true : PHPMailer lance une exception en cas d'erreur
        $mail = new PHPMailer(true);

        // Connexion au serveur SMTP (Mailpit en local, Infomaniak en ligne)
        $mail->isSMTP();
        $mail->Host = $this->config['host'];
        $mail->Port = filter_var($this->config['port'], FILTER_VALIDATE_INT);
        $mail->SMTPAuth = $authentication;

        if ($authentication) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Username = $this->config['username'];
            $mail->Password = $this->config['password'];
        }

        $mail->CharSet = "UTF-8";
        $mail->Encoding = "base64";

        // Expéditeur et destinataire
        $mail->setFrom($this->config['from_email'], $this->config['from_name']);
        $mail->addAddress($destinataire);

        // Contenu : version HTML + version texte (sans les balises)
        $mail->isHTML(true);
        $mail->Subject = $sujet;
        $mail->Body = $corpsHtml;
        $mail->AltBody = strip_tags($corpsHtml);

        $mail->send();
    }
}
