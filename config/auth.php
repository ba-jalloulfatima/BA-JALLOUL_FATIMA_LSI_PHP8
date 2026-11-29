<?php
declare(strict_types=1);
require_once __DIR__ . '/database.php';

const SESSION_TIMEOUT = 900; // 15 minutes d'inactivité

function is_https(): bool
{
    return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
}

function clear_remember_cookie(): void
{
    setcookie('remember_me', '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function requireRole(string $role): void
{
    if (($_SESSION['role'] ?? '') !== $role) {
        http_response_code(403);
        exit('Accès refusé.');
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Restauration automatique via "Se souvenir de moi"
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    $token = (string) $_COOKIE['remember_me'];

    if (preg_match('/^[a-f0-9]{64}$/', $token)) {
        $stmt = $pdo->prepare(
            'SELECT id, nom, role FROM users WHERE remember_token = :h'
        );
        $stmt->execute(['h' => hash('sha256', $token)]);
        $user = $stmt->fetch();

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id']       = (int) $user['id'];
            $_SESSION['nom']           = $user['nom'];
            $_SESSION['role']          = $user['role'];
            $_SESSION['last_activity'] = time();
        } else {
            clear_remember_cookie(); // token invalide / révoqué
        }
    } else {
        clear_remember_cookie();
    }
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Expiration par inactivité
if (isset($_SESSION['last_activity'])
    && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {

    // Révocation du token remember-me (sinon reconnexion automatique)
    $pdo->prepare('UPDATE users SET remember_token = NULL WHERE id = :id')
        ->execute(['id' => (int) $_SESSION['user_id']]);
    clear_remember_cookie();

    session_unset();
    session_destroy();
    header('Location: login.php?timeout=1');
    exit;
}

$_SESSION['last_activity'] = time();