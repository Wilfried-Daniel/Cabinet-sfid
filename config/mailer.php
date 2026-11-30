<?php

// Configuration pour l'envoi d'emails via PHPMailer
// Les valeurs sont récupérées depuis le fichier .env à la racine du projet.

return [
    'host' => $_ENV['SMTP_HOST'] ?? '',
    'username' => $_ENV['SMTP_USER'] ?? '',
    'password' => $_ENV['SMTP_PASS'] ?? '',
    'port' => (int) ($_ENV['SMTP_PORT'] ?? 587),
    'encryption' => strtolower($_ENV['SMTP_SCHEME'] ?? '') === 'ssl' ? 'ssl' : 'tls',
    'from_address' => $_ENV['MAIL_FROM_ADDRESS'] ?? '',
    'from_name' => $_ENV['MAIL_FROM_NAME'] ?? 'Cabinet SFID',
];
