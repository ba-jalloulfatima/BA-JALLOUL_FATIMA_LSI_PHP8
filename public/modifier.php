<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/layout.php';

if ($_SESSION['role'] !== 'encadrant') {
    http_response_code(403);
    exit('Accès refusé.');
}

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: sujets.php?msg=invalide');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT titre, description, technologies FROM sujets_pfe
     WHERE id = :id AND encadrant_id = :enc AND statut = \'disponible\''
);
$stmt->execute(['id' => $id, 'enc' => $_SESSION['user_id']]);
$sujet = $stmt->fetch();

if (!$sujet) {
    header('Location: sujets.php?msg=interdit');
    exit;
}

$erreur       = '';
$titre        = $sujet['titre'];
$description  = $sujet['description'];
$technologies = $sujet['technologies'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre        = input_str($_POST, 'titre');
    $description  = input_str($_POST, 'description');
    $technologies = input_str($_POST, 'technologies');

    if ($titre === '' || $description === '' || $technologies === '') {
        $erreur = t('err_required');
    } elseif (mb_strlen($titre) > 200 || mb_strlen($technologies) > 150) {
        $erreur = t('err_length');
    } else {
        $upd = $pdo->prepare(
            'UPDATE sujets_pfe
             SET titre = :titre, description = :description, technologies = :tech
             WHERE id = :id AND encadrant_id = :enc AND statut = \'disponible\''
        );
        $upd->execute([
            'titre'       => $titre,
            'description' => $description,
            'tech'        => $technologies,
            'id'          => $id,
            'enc'         => $_SESSION['user_id'],
        ]);
        header('Location: sujets.php?msg=modifie');
        exit;
    }
}

render_head(t('edit_title'));
?>
<h1 class="h3 mb-3"><?= e(t('edit_h1')) ?></h1>

<?php if ($erreur !== ''): ?>
    <div class="alert alert-danger"><?= e($erreur) ?></div>
<?php endif; ?>

<form method="post" class="card card-body">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <div class="mb-3">
        <label for="titre" class="form-label"><?= e(t('field_title')) ?></label>
        <input type="text" class="form-control" id="titre" name="titre"
               value="<?= e($titre) ?>" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label"><?= e(t('field_description')) ?></label>
        <textarea class="form-control" id="description" name="description" rows="4" required><?= e($description) ?></textarea>
    </div>
    <div class="mb-3">
        <label for="technologies" class="form-label"><?= e(t('field_tech')) ?></label>
        <input type="text" class="form-control" id="technologies" name="technologies"
               value="<?= e($technologies) ?>" required>
    </div>
    <div>
        <button type="submit" class="btn btn-primary"><?= e(t('save')) ?></button>
        <a href="sujets.php" class="btn btn-outline-secondary"><?= e(t('cancel')) ?></a>
    </div>
</form>
<?php render_foot();