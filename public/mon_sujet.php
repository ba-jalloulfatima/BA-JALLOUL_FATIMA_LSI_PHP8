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

render_head('Mon sujet');
?>
<h1 class="h3 mb-3">Mon sujet PFE</h1>

<?php if ($sujet): ?>
    <div class="card">
        <div class="card-body">
            <h2 class="h5 card-title"><?= e($sujet['titre']) ?></h2>
            <p class="card-text"><?= e($sujet['description']) ?></p>
            <p class="mb-1"><strong>Technologies :</strong> <?= e($sujet['technologies']) ?></p>
            <p class="mb-0"><strong>Encadrant :</strong> <?= e($sujet['encadrant']) ?></p>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning">
        Vous n'avez pas encore réservé de sujet.
        <a href="sujets.php" class="alert-link">Voir le catalogue</a>
    </div>
<?php endif; ?>
<?php render_foot();