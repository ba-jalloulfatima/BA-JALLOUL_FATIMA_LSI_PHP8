<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/layout.php';

$texte = get_lang() === 'en' ? 'Welcome' : 'Bienvenue';

render_head('Accueil');
?>
<h1 class="h3"><?= e($texte) ?> <?= e($_SESSION['nom']) ?></h1>
<p class="text-secondary">Rôle :
    <span class="badge text-bg-secondary"><?= e($_SESSION['role']) ?></span>
</p>
<?php render_foot();