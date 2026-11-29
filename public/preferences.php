<?php
declare(strict_types=1);
// À enregistrer sous le nom: public/preferences.php
require __DIR__ . '/../config/preferences.php';

const PAGES_AUTORISEES = ['index.php', 'sujets.php', 'publier.php', 'mon_sujet.php', 'login.php'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $theme = is_string($_POST['theme'] ?? null) ? $_POST['theme'] : '';
    $lang  = is_string($_POST['lang'] ?? null) ? $_POST['lang'] : '';

    $options = [
        'expires'  => time() + 30 * 24 * 3600,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ];

    if (in_array($theme, THEMES, true)) {
        setcookie('theme', $theme, $options);
    }
    if (in_array($lang, LANGS, true)) {
        setcookie('lang', $lang, $options);
    }

    // Retour à la page d'origine (liste blanche => pas d'open redirect)
    $retour = basename(is_string($_POST['retour'] ?? null) ? $_POST['retour'] : '');
    if (!in_array($retour, PAGES_AUTORISEES, true)) {
        $retour = 'index.php';
    }
    header('Location: ' . $retour);
    exit;
}

header('Location: index.php');
exit;