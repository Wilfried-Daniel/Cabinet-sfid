<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class ContactController
{
    public function send()
    {
        // Démarrer la session si ce n'est pas déjà fait
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // 1. Validation des données côté serveur
        $errors = [];
        // Note: Les noms de champs sont changés de 'fullname' à 'name' et 'service' est supprimé.
        $name = trim($_POST['fullname'] ?? '');
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $phone = trim($_POST['phone'] ?? '');
        $service = trim($_POST['service'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (empty($name)) {
            $errors[] = 'Le nom est requis.';
        }
        if (!$email) {
            $errors[] = "L'adresse e-mail est invalide.";
        }
        if (strlen($message) < 10) {
            $errors[] = 'Le message doit contenir au moins 10 caractères.';
        }

        // Si des erreurs de validation sont trouvées, on redirige avec les erreurs
        if (!empty($errors)) {
            $_SESSION['form_feedback'] = [
                'success' => false,
                'message' => implode(' ', $errors),
            ];
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php?page=contact'));
            exit();
        }

        // 2. Envoi de l'e-mail
        $mailerConfig = require __DIR__ . '/../../config/mailer.php';
        $mail = new PHPMailer(true);

        try {
            // Configuration du serveur SMTP
            $mail->isSMTP();
            $mail->Host = $mailerConfig['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $mailerConfig['username'];
            $mail->Password = $mailerConfig['password'];
            $mail->SMTPSecure = $mailerConfig['encryption'] === 'ssl'
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $mailerConfig['port'];
            $mail->CharSet = 'UTF-8';

            // Destinataires
            $mail->setFrom(
                $mailerConfig['from_address'],
                $mailerConfig['from_name'],
            );
            $mail->addAddress(
                $mailerConfig['from_address'],
                $mailerConfig['from_name'],
            ); // L'e-mail est envoyé à nous-mêmes
            $mail->addReplyTo($email, $name); // Pour pouvoir répondre directement au visiteur

            // Contenu de l'e-mail
            $mail->isHTML(true);
            $mail->Subject = "Nouveau message de contact de {$name}";
            $mail->Body =
                'Vous avez reçu un nouveau message depuis le formulaire de contact de votre site.<br><br>' .
                '<b>Nom :</b> ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '<br>' .
                '<b>Email :</b> ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '<br>' .
                '<b>Téléphone :</b> ' . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . '<br>' .
                '<b>Service :</b> ' . htmlspecialchars($service, ENT_QUOTES, 'UTF-8') . '<br><br>' .
                '<b>Message :</b><br>' .
                nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
            $mail->AltBody = "Nom: {$name}\nEmail: {$email}\nTéléphone: {$phone}\nService: {$service}\n\nMessage:\n{$message}";

            $mail->send();

            // Stocker le message de succès dans la session
            $_SESSION['form_feedback'] = [
                'success' => true,
                'message' =>
                    'Votre message a bien été envoyé. Nous vous répondrons bientôt.',
            ];
        } catch (Exception $e) {
            // Stocker le message d'erreur dans la session
            $_SESSION['form_feedback'] = [
                'success' => false,
                'message' => "Le message n'a pas pu être envoyé. Erreur: {$mail->ErrorInfo}",
            ];
        }

        // 3. Redirection vers la page de contact
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php?page=contact'));
        exit();
    }
}

// Assurez-vous que le fichier est appelé via une requête qui nécessite son exécution.
if (isset($_GET['action']) && $_GET['action'] == 'send') {
    $contactController = new ContactController();
    $contactController->send();
}
