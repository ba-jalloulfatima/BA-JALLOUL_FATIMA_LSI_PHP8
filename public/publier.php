<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/layout.php';

if ($_SESSION['role'] !== 'encadrant') {
    http_response_code(403);
    exit('Accès refusé.');
}

$erreur = '';
$titre = $description = $technologies = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre        = input_str($_POST, 'titre');
    $description  = input_str($_POST, 'description');
    $technologies = input_str($_POST, 'technologies');

    if ($titre === '' || $description === '' || $technologies === '') {
        $erreur = 'Tous les champs sont obligatoires.';
    } elseif (mb_strlen($titre) > 200 || mb_strlen($technologies) > 150) {
        $erreur = 'Titre (200 max) ou technologies (150 max) trop long.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO sujets_pfe (titre, description, technologies, encadrant_id)
             VALUES (:titre, :description, :technologies, :encadrant_id)'
        );
        $stmt->execute([
            'titre'        => $titre,
            'description'  => $description,
            'technologies' => $technologies,
            'encadrant_id' => $_SESSION['user_id'],
        ]);
        header('Location: sujets.php');
        exit;
    }
}

render_head('Publier un sujet');
?>
<h1 class="h3 mb-3">Publier un sujet PFE</h1>

<?php if ($erreur !== ''): ?>
    <div class="alert alert-danger"><?= e($erreur) ?></div>
<?php endif; ?>

<form method="post" class="card card-body">
    <div class="mb-3">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" class="form-control" id="titre" name="titre"
               value="<?= e($titre) ?>" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="4" required><?= e($description) ?></textarea>
    </div>
    <div class="mb-3">
        <label for="technologies" class="form-label">Technologies</label>
        <input type="text" class="form-control" id="technologies" name="technologies"
               placeholder="ex: PHP, MySQL" value="<?= e($technologies) ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Publier</button>
</form>
<?php render_foot();