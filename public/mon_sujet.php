<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/layout.php';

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

render_head(t('my_subject'));
?>
<h1 class="h3 mb-3"><?= e(t('my_subject_h1')) ?></h1>

<?php if ($sujet): ?>
    <div class="card">
        <div class="card-body">
            <h2 class="h5 card-title"><?= e($sujet['titre']) ?></h2>
            <p class="card-text"><?= e($sujet['description']) ?></p>
            <p class="mb-1"><strong><?= e(t('label_tech')) ?></strong> <?= e($sujet['technologies']) ?></p>
            <p class="mb-0"><strong><?= e(t('label_supervisor')) ?></strong> <?= e($sujet['encadrant']) ?></p>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning">
        <?= e(t('no_subject')) ?>
        <a href="sujets.php" class="alert-link"><?= e(t('see_catalogue')) ?></a>
    </div>
<?php endif; ?>
<?php render_foot();