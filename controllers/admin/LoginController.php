<?php

// 1. Inclusion de VOTRE fichier de connexion et du modèle
require_once __DIR__ . '/../../config/bdd.php';
require_once __DIR__ . '/../../models/admin/LoginModel.php';

$error = null;

function nettoyer_champ(string $donnees)
{
    return htmlspecialchars(stripslashes(trim($donnees)));
}

// session_start();

// --- Rate Limiting ---
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_ATTEMPT_WINDOW', 300); // 5 minutes in seconds

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is currently locked out
    // Verifie si l'utilisateur n'est pas déja bloqué
    if (
        isset($_SESSION['login_attempts']) &&
        $_SESSION['login_attempts'] >= MAX_LOGIN_ATTEMPTS
    ) {
        $time_since_last_attempt = time() - $_SESSION['login_attempt_time'];
        if ($time_since_last_attempt < LOGIN_ATTEMPT_WINDOW) {
            $time_to_wait = LOGIN_ATTEMPT_WINDOW - $time_since_last_attempt;
            $error =
                'Trop de tentatives de connexion. Veuillez patienter ' .
                ceil($time_to_wait / 60) .
                ' minutes avant de réessayer.';
        } else {
            // Time window has passed, reset attempts
            unset($_SESSION['login_attempts']);
            unset($_SESSION['login_attempt_time']);
        }
    }

    // Proceed with login attempt only if not rate-limited
    if ($error === null) {
        // Vérification du jeton CSRF
        if (
            !isset($_POST['csrf_token']) ||
            $_POST['csrf_token'] !== $_SESSION['csrf_token']
        ) {
            $error = 'Erreur de sécurité (jeton CSRF invalide).';
        } else {
            // Récupération et nettoyage des données
            $email = nettoyer_champ($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            // Validation des différents champs
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error['email'] = 'Veuillez entrer un email valide.';
            }
            if (strlen($password) < 8) {
                $error['password'] =
                    'Le mot de passe doit contenir au moins 8 caractères.';
            }

            if (!empty($email) && !empty($password)) {
                // 2. On instancie le modèle en lui passant votre variable $pdo
                $adminModel = new LoginModel($pdo);
                $admin = $adminModel->getAdminByEmail($email);

                if ($admin && password_verify($password, $admin['password'])) {
                    // Reset login attempts on successful login
                    unset($_SESSION['login_attempts']);
                    unset($_SESSION['login_attempt_time']);

                    session_regenerate_id(true);

                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_name'] = $admin['name'];

                    $adminModel->updateLastLogin($admin['id']);

                    // 3. Redirection vers votre tableau de bord (à adapter selon vos routes)
                    header('Location: index.php?page=dashboard');
                    // header("Location: /views/admin/dashboard/stats.php");
                    exit();
                } else {
                    // Increment login attempts on failure
                    $_SESSION['login_attempts'] =
                        ($_SESSION['login_attempts'] ?? 0) + 1;
                    $_SESSION['login_attempt_time'] = time();
                    $error = 'Adresse e-mail ou mot de passe incorrect.';
                }
            } else {
                // Also count empty submission as a failed attempt
                $_SESSION['login_attempts'] =
                    ($_SESSION['login_attempts'] ?? 0) + 1;
                $_SESSION['login_attempt_time'] = time();
                $error = 'Veuillez remplir tous les champs.';
            }
        }
    }
}

$lockout_time = null;
// Vérifier si l'utilisateur est actuellement bloqué et passer le temps restant à la vue
if (
    isset($_SESSION['login_attempts']) &&
    $_SESSION['login_attempts'] >= MAX_LOGIN_ATTEMPTS
) {
    $time_since_last_attempt = time() - $_SESSION['login_attempt_time'];
    if ($time_since_last_attempt < LOGIN_ATTEMPT_WINDOW) {
        $lockout_time = LOGIN_ATTEMPT_WINDOW - $time_since_last_attempt;
    }
}

// Génération du jeton CSRF pour le formulaire
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 4. Inclusion de votre vue contenant le formulaire HTML Tailwind
require_once __DIR__ . '/../../views/admin/login.php';
