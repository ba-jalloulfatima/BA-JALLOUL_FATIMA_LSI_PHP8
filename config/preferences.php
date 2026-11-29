<?php
declare(strict_types=1);

const THEMES = ['light', 'dark'];
const LANGS  = ['fr', 'en'];

function get_theme(): string
{
    $t = $_COOKIE['theme'] ?? 'light';
    return in_array($t, THEMES, true) ? $t : 'light';
}

function get_lang(): string
{
    $l = $_COOKIE['lang'] ?? 'fr';
    return in_array($l, LANGS, true) ? $l : 'fr';
}