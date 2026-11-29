<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';

if ($_SESSION['role'] !== 'encadrant') {
    http_response_code(403);
    exit('Accès refusé.');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: sujets.php');
    exit;
}

$id = filter_var($_POST['sujet_id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: sujets.php?msg=invalide');
    exit;
}

$stmt = $pdo->prepare(
    'DELETE FROM sujets_pfe
     WHERE id = :id AND encadrant_id = :enc AND statut = \'disponible\''
);
$stmt->execute(['id' => $id, 'enc' => $_SESSION['user_id']]);

$resultat = $stmt->rowCount() === 1 ? 'supprime' : 'interdit';
header('Location: sujets.php?msg=' . $resultat);
exit;