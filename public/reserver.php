<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';

if ($_SESSION['role'] !== 'etudiant') {
    http_response_code(403);
    exit('Accès refusé.');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: sujets.php');
    exit;
}

$sujetId = filter_var($_POST['sujet_id'] ?? '', FILTER_VALIDATE_INT);
if ($sujetId === false || $sujetId < 1) {
    header('Location: sujets.php?msg=invalide');
    exit;
}
$etudiantId = $_SESSION['user_id'];
$resultat   = 'erreur';

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare('SELECT id FROM sujets_pfe WHERE etudiant_id = :e FOR UPDATE');
    $stmt->execute(['e' => $etudiantId]);

    if ($stmt->fetch()) {
        $pdo->rollBack();
        $resultat = 'deja';
    } else {
        $stmt = $pdo->prepare('SELECT statut FROM sujets_pfe WHERE id = :id FOR UPDATE');
        $stmt->execute(['id' => $sujetId]);
        $sujet = $stmt->fetch();

        if (!$sujet || $sujet['statut'] !== 'disponible') {
            $pdo->rollBack();
            $resultat = 'indisponible';
        } else {
            $upd = $pdo->prepare(
                "UPDATE sujets_pfe SET statut = 'reserve', etudiant_id = :e WHERE id = :id"
            );
            $upd->execute(['e' => $etudiantId, 'id' => $sujetId]);
            $pdo->commit();
            $resultat = 'ok';
        }
    }
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log($e->getMessage());
    $resultat = ($e->getCode() === '23000') ? 'deja' : 'erreur';
}

header('Location: sujets.php?msg=' . $resultat);
exit;