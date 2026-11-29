<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/../config/database.php';

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare('UPDATE users SET remember_token = NULL WHERE id = :id');
    $stmt->execute(['id' => (int) $_SESSION['user_id']]);
}

// Suppression du cookie remember_me (mêmes options que lors de sa création)
setcookie('remember_me', '', [
    'expires'  => time() - 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;