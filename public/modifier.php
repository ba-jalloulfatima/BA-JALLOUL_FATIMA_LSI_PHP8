<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/navbar.php';

require_once __DIR__ . '/../config/preferences.php';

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
    $titre        = trim($_POST['titre'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');

    if ($titre === '' || $description === '' || $technologies === '') {
        $erreur = 'Tous les champs sont obligatoires.';
    } elseif (mb_strlen($titre) > 200 || mb_strlen($technologies) > 150) {
        $erreur = 'Titre (200 max) ou technologies (150 max) trop long.';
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
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(get_lang(), ENT_QUOTES, 'UTF-8') ?>">
<head><meta charset="UTF-8"><title>Modifier un sujet</title></head>
<body>
<?php render_navbar(); ?>

<h1>Modifier le sujet</h1>

<?php if ($erreur !== ''): ?>
    <p style="color:red"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="post">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <input type="text" name="titre"
           value="<?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>" required><br>
    <textarea name="description" required><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea><br>
    <input type="text" name="technologies"
           value="<?= htmlspecialchars($technologies, ENT_QUOTES, 'UTF-8') ?>" required><br>
    <button type="submit">Enregistrer</button>
</form>
</body>
</html>