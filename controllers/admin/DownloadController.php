<?php

// Démarre la session pour vérifier l'authentification
session_start();

// 1. Vérification de l'authentification de l'administrateur
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403); // Accès interdit
    die(
        "Accès non autorisé. Vous devez être connecté en tant qu'administrateur."
    );
}

// 2. Inclusion des dépendances
require_once __DIR__ . '/../../config/bdd.php';
require_once __DIR__ . '/../../models/admin/AdminCandidatureModel.php';

// 3. Validation de l'ID du document
$documentId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$documentId) {
    http_response_code(400); // Mauvaise requête
    die('ID de document invalide.');
}

// 4. Récupération des informations du document depuis la base de données
$candidatureModel = new AdminCandidatureModel($pdo);
$document = $candidatureModel->getDocumentById($documentId);

if (!$document) {
    http_response_code(404); // Non trouvé
    die('Document non trouvé.');
}

// 5. Construction du chemin complet et sécurisé vers le fichier
// Le chemin est reconstruit depuis la racine pour plus de sécurité
$filePath = __DIR__ . '/../../public/' . $document['chemin'];

// 6. Vérification de l'existence du fichier sur le disque
if (!file_exists($filePath) || !is_readable($filePath)) {
    http_response_code(404);
    die('Fichier non trouvé sur le serveur.');
}

// 7. Envoi du fichier au navigateur
header('Content-Type: ' . $document['type_mime']);
header(
    'Content-Disposition: attachment; filename="' .
        basename($document['nom_original']) .
        '"',
);
header('Content-Length: ' . $document['taille']);
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');

// Nettoie le tampon de sortie avant de lire le fichier
ob_clean();
flush();

readfile($filePath);
exit();
