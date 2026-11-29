<?php
declare(strict_types=1);
require __DIR__ . '/database.php';

const SESSION_TIMEOUT =  900 ;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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
        }
    }
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (isset($_SESSION['last_activity'])
    && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
    session_unset();
    session_destroy();
    header('Location: login.php?timeout=1');
    exit;
}

$_SESSION['last_activity'] = time();