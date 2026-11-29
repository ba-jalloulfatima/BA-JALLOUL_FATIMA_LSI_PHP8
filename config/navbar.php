<?php
declare(strict_types=1);
require_once __DIR__ .'/../config/auth.php';
require_once __DIR__ .'/../config/navbar.php';

require_once __DIR__ . '/preferences.php';

function render_navbar(): void
{
    $theme  = get_theme();
    $lang   = get_lang();
    $role   = (string) ($_SESSION['role'] ?? '');
    $retour = basename($_SERVER['PHP_SELF']);
    $css    = $theme === 'dark'
        ? 'body{background:#222;color:#fff}a{color:#8ab4f8}'
        : 'body{background:#fff;color:#000}';
    $tr = [
        'fr' => ['home' => 'Accueil', 'cat' => 'Catalogue', 'pub' => 'Publier un sujet',
                 'mon' => 'Mon sujet', 'out' => 'Se déconnecter'],
        'en' => ['home' => 'Home', 'cat' => 'Catalogue', 'pub' => 'Publish a subject',
                 'mon' => 'My subject', 'out' => 'Log out'],
    ][$lang];
    ?>
<style><?= htmlspecialchars($css, ENT_QUOTES, 'UTF-8') ?></style>
<nav>
    <a href="index.php"><?= htmlspecialchars($tr['home'], ENT_QUOTES, 'UTF-8') ?></a> |
    <a href="sujets.php"><?= htmlspecialchars($tr['cat'], ENT_QUOTES, 'UTF-8') ?></a> |
    <?php if ($role === 'encadrant'): ?>
        <a href="publier.php"><?= htmlspecialchars($tr['pub'], ENT_QUOTES, 'UTF-8') ?></a> |
    <?php elseif ($role === 'etudiant'): ?>
        <a href="mon_sujet.php"><?= htmlspecialchars($tr['mon'], ENT_QUOTES, 'UTF-8') ?></a> |
    <?php endif; ?>
    <a href="logout.php"><?= htmlspecialchars($tr['out'], ENT_QUOTES, 'UTF-8') ?></a>

    <form method="post" action="preferences.php" style="display:inline;margin-left:1em">
        <input type="hidden" name="retour" value="<?= htmlspecialchars($retour, ENT_QUOTES, 'UTF-8') ?>">
        <select name="theme">
            <option value="light" <?= $theme === 'light' ? 'selected' : '' ?>>Clair</option>
            <option value="dark" <?= $theme === 'dark' ? 'selected' : '' ?>>Sombre</option>
        </select>
        <select name="lang">
            <option value="fr" <?= $lang === 'fr' ? 'selected' : '' ?>>FR</option>
            <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>EN</option>
        </select>
        <button type="submit">OK</button>
    </form>
</nav>
<?php
}