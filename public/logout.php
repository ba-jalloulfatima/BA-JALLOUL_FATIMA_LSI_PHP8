<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/../config/database.php';

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare('UPDATE users SET remember_token = NULL WHERE id = :id');
    $stmt->execute(['id' => $_SESSION['user_id']]);
}

$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;