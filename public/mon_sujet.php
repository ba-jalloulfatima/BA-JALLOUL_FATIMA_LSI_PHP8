<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/navbar.php';
require_once __DIR__ . '/../config/preferences.php';
if ($_SESSION['role'] !== 'etudiant') {
    http_response_code(403);
    exit('Accès refusé.');
}

$stmt = $pdo->prepare(
    'SELECT s.titre, s.description, s.technologies, u.nom AS encadrant
     FROM sujets_pfe s
     JOIN users u ON u.id = s.encadrant_id
     WHERE s.etudiant_id = :id'
);
$stmt->execute(['id' => $_SESSION['user_id']]);
$sujet = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(get_lang(), ENT_QUOTES, 'UTF-8') ?>">
<head><meta charset="UTF-8"><title>Mon sujet</title></head>
<body>
<?php render_navbar(); ?>
<h1>Mon sujet PFE</h1>
<?php if ($sujet): ?>
    <p><strong>Titre :</strong> <?= htmlspecialchars($sujet['titre'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Description :</strong> <?= htmlspecialchars($sujet['description'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Technologies :</strong> <?= htmlspecialchars($sujet['technologies'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Encadrant :</strong> <?= htmlspecialchars($sujet['encadrant'], ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?>
    <p>Vous n'avez pas encore réservé de sujet.</p>
<?php endif; ?>
</body>
</html>