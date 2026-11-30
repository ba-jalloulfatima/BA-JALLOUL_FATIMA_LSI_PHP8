<?php
declare(strict_types=1);
require_once __DIR__ . '/lang.php';

function e(string $valeur): string
{
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

function input_str(array $source, string $cle): string
{
    $v = $source[$cle] ?? '';
    return is_string($v) ? trim($v) : '';
}

function render_head(string $titre): void
{
    $theme  = get_theme();
    $lang   = get_lang();
    $role   = (string) ($_SESSION['role'] ?? '');
    $retour = basename($_SERVER['PHP_SELF']);
    ?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" data-bs-theme="<?= e($theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?></title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
        <div class="container">
            <a class="navbar-brand" href="index.php">PFE LSI</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menu" aria-controls="menu" aria-expanded="false"
                    aria-label="<?= e(t('menu')) ?>">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><?= e(t('home')) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="sujets.php"><?= e(t('catalogue')) ?></a></li>
                    <?php if ($role === 'encadrant'): ?>
                        <li class="nav-item"><a class="nav-link" href="publier.php"><?= e(t('publish')) ?></a></li>
                    <?php elseif ($role === 'etudiant'): ?>
                        <li class="nav-item"><a class="nav-link" href="mon_sujet.php"><?= e(t('my_subject')) ?></a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="logout.php"><?= e(t('logout')) ?></a></li>
                </ul>
                <form method="post" action="preferences.php" class="d-flex gap-2">
                    <input type="hidden" name="retour" value="<?= e($retour) ?>">
                    <select name="theme" class="form-select form-select-sm" style="min-width: 6.5rem">
                        <option value="light" <?= $theme === 'light' ? 'selected' : '' ?>><?= e(t('theme_light')) ?></option>
                        <option value="dark" <?= $theme === 'dark' ? 'selected' : '' ?>><?= e(t('theme_dark')) ?></option>
                    </select>
                    <select name="lang" class="form-select form-select-sm">
                        <option value="fr" <?= $lang === 'fr' ? 'selected' : '' ?>>FR</option>
                        <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>EN</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary"><?= e(t('ok')) ?></button>
                </form>
            </div>
        </div>
    </nav>
</header>
<main class="container py-4">
<?php
}

function render_foot(): void
{
    ?>
</main>
<footer class="container text-center text-secondary py-3 border-top">
    <small><?= e(t('footer')) ?></small>
</footer>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
}