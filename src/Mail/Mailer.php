<?php

namespace Mail;

use PHPMailer\PHPMailer\PHPMailer;

class Mailer {
    const MAIL_CONFIGURATION_FILE = __DIR__ . '/../../config/mail.ini';

    private array $config;

    public function __construct() {
        $config = parse_ini_file(self::MAIL_CONFIGURATION_FILE);

        if (!$config) {
            throw new \Exception("Erreur lors de la lecture du fichier de configuration : " . self::MAIL_CONFIGURATION_FILE);
        }

        $this->config = $config;
    }

    public function send(string $toEmail, string $toName, string $subject, string $htmlBody, string $textBody): void {
        // true = PHPMailer lance une exception en cas d'échec
        $mail = new PHPMailer(true);

        // Connexion au serveur SMTP
        $mail->isSMTP();
        $mail->Host = $this->config['host'];
        $mail->Port = filter_var($this->config['port'], FILTER_VALIDATE_INT);

        $authentication = filter_var($this->config['authentication'], FILTER_VALIDATE_BOOLEAN);
        $mail->SMTPAuth = $authentication;
        if ($authentication) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Username = $this->config['username'];
            $mail->Password = $this->config['password'];
        }

        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        // Expéditeur et destinataire
        $mail->setFrom($this->config['from_email'], $this->config['from_name']);
        $mail->addAddress($toEmail, $toName);

        // Contenu : une version HTML et une version texte brut
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = $textBody;

        $mail->send();
    }
}
