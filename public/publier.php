<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/navbar.php';

if ($_SESSION['role'] !== 'encadrant') {
    http_response_code(403);
    exit('Accès refusé.');
}

$erreur = '';
$titre = $description = $technologies = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre        = trim($_POST['titre'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');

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
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(get_lang(), ENT_QUOTES, 'UTF-8') ?>">
<head><meta charset="UTF-8"><title>Publier un sujet</title></head>
<body>
<?php render_navbar(); ?>

<h1>Publier un sujet PFE</h1>

<?php if ($erreur !== ''): ?>
    <p style="color:red"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="post">
    <input type="text" name="titre" placeholder="Titre"
           value="<?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>" required><br>
    <textarea name="description" placeholder="Description" required><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea><br>
    <input type="text" name="technologies" placeholder="Technologies (ex: PHP, MySQL)"
           value="<?= htmlspecialchars($technologies, ENT_QUOTES, 'UTF-8') ?>" required><br>
    <button type="submit">Publier</button>
</form>
</body>
</html>