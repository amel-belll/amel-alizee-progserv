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
        $mail->Body = $this->mettreEnForme($corpsHtml);
        $mail->AltBody = strip_tags($corpsHtml);

        $mail->send();
    }
    // Crée un bouton pour un e-mail (le style est écrit dans la balise, pour Gmail)
    public function bouton(string $lien, string $texte): string {
        return '<p style="text-align: center; margin: 28px 0;">'
            . '<a href="' . htmlspecialchars($lien) . '" style="display: inline-block; padding: 12px 28px; '
            . 'background-color: #2ea7e8; background-image: linear-gradient(#7fd3ff, #1a8fd6); '
            . 'color: #ffffff; font-weight: bold; text-decoration: none; border-radius: 999px; '
            . 'border: 1px solid #1677b8;">'
            . htmlspecialchars($texte)
            . '</a></p>';
    }

    // Place le contenu dans un cadre au style Zoomy (en-tête bleu, carte blanche, pied de page)
    private function mettreEnForme(string $contenu): string {
        return '<div style="margin: 0; padding: 32px 16px; background-color: #cdeffd; '
            . 'background-image: linear-gradient(#bfe9ff, #e8f8ff); font-family: Arial, Helvetica, sans-serif;">'

            // La carte
            . '<div style="max-width: 520px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; '
            . 'border: 1px solid #9fd8f5; overflow: hidden;">'

            // En-tête : bandeau bleu avec le nom du site
            . '<div style="padding: 18px 24px; background-color: #2ea7e8; '
            . 'background-image: linear-gradient(#8adcff, #1a8fd6); color: #ffffff; '
            . 'font-size: 24px; font-weight: bold;">'
            . '🌐 Zoomy'
            . '</div>'

            // Le contenu de l'e-mail
            . '<div style="padding: 24px; color: #0b3c5d; font-size: 16px; line-height: 1.5;">'
            . $contenu
            . '</div>'

            . '</div>'

            // Pied de page
            . '<p style="text-align: center; color: #4a7a99; font-size: 12px; margin-top: 16px;">'
            . 'Zoomy · <a href="' . htmlspecialchars($this->getUrlSite()) . '" style="color: #1a8fd6;">'
            . htmlspecialchars($this->getUrlSite())
            . '</a></p>'

            . '</div>';
    }
}
