<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/layout.php';

render_head(t('home'));
?>
<h1 class="h3"><?= e(t('welcome')) ?> <?= e($_SESSION['nom']) ?></h1>
<p class="text-secondary"><?= e(t('role_label')) ?>
    <span class="badge text-bg-secondary"><?= e(t('role_' . $_SESSION['role'])) ?></span>
</p>
<?php render_foot();