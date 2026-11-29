<?php
declare(strict_types=1);
require __DIR__ . '/../config/preferences.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $theme = $_POST['theme'] ?? '';
    $lang  = $_POST['lang'] ?? '';

    $options = [ 
        'expires'  => time() + 30 * 24 * 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ];

    if (in_array($theme, THEMES, true)) {
        setcookie('theme', $theme, $options);
    }
    if (in_array($lang, LANGS, true)) {
        setcookie('lang', $lang, $options);
    }
}

header('Location: index.php');
exit;
?>