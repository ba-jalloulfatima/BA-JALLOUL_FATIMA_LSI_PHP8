<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/layout.php';

$role = $_SESSION['role'];
$uid  = $_SESSION['user_id'];

$statut = input_str($_GET, 'statut');
if (!in_array($statut, ['disponible', 'reserve'], true)) {
    $statut = '';
}
$motcle = input_str($_GET, 'motcle');

$stmt = $pdo->prepare(
    'SELECT s.id, s.titre, s.description, s.technologies, s.statut,
            s.etudiant_id, s.encadrant_id, u.nom AS encadrant
     FROM sujets_pfe s
     JOIN users u ON u.id = s.encadrant_id
     WHERE (:statut = \'\' OR s.statut = :statut2)
       AND (:motcle = \'\' OR s.technologies LIKE :motcle2)
     ORDER BY s.created_at DESC'
);
$stmt->execute([
    'statut'  => $statut,
    'statut2' => $statut,
    'motcle'  => $motcle,
    'motcle2' => '%' . $motcle . '%',
]);
$sujets = $stmt->fetchAll();

$messages = [
    'ok'           => 'Sujet réservé avec succès.',
    'deja'         => 'Vous avez déjà réservé un sujet.',
    'indisponible' => 'Ce sujet n\'est plus disponible.',
    'invalide'     => 'Requête invalide.',
    'interdit'     => 'Action non autorisée.',
    'modifie'      => 'Sujet modifié.',
    'supprime'     => 'Sujet supprimé.',
    'erreur'       => 'Erreur technique, réessayez.',
];
$msg = $messages[input_str($_GET, 'msg')] ?? '';

render_head('Catalogue des sujets');
?>
<h1 class="h3 mb-3">Catalogue des sujets PFE</h1>

<?php if ($msg !== ''): ?>
    <div class="alert alert-info"><?= e($msg) ?></div>
<?php endif; ?>

<form method="get" class="row g-2 mb-3">
    <div class="col-sm-4">
        <select name="statut" class="form-select">
            <option value="">Tous les statuts</option>
            <option value="disponible" <?= $statut === 'disponible' ? 'selected' : '' ?>>Disponible</option>
            <option value="reserve" <?= $statut === 'reserve' ? 'selected' : '' ?>>Réservé</option>
        </select>
    </div>
    <div class="col-sm-5">
        <input type="text" name="motcle" class="form-control"
               placeholder="Technologie (ex: PHP)" value="<?= e($motcle) ?>">
    </div>
    <div class="col-sm-3">
        <button type="submit" class="btn btn-primary w-100">Filtrer</button>
    </div>
</form>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
    <thead>
        <tr>
            <th>Titre</th><th>Description</th><th>Technologies</th>
            <th>Encadrant</th><th>Statut</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($sujets as $s): ?>
        <tr>
            <td><?= e($s['titre']) ?></td>
            <td><?= e($s['description']) ?></td>
            <td><?= e($s['technologies']) ?></td>
            <td><?= e($s['encadrant']) ?></td>
            <td>
                <span class="badge <?= $s['statut'] === 'disponible' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                    <?= e($s['statut']) ?>
                </span>
            </td>
            <td>
            <?php if ($role === 'encadrant' && (int) $s['encadrant_id'] === $uid && $s['statut'] === 'disponible'): ?>
                <a class="btn btn-sm btn-outline-primary" href="modifier.php?id=<?= (int) $s['id'] ?>">Modifier</a>
                <form method="post" action="supprimer.php" class="d-inline"
                      onsubmit="return confirm('Supprimer ce sujet ?');">
                    <input type="hidden" name="sujet_id" value="<?= (int) $s['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                </form>
            <?php elseif ($s['statut'] === 'reserve' && $role === 'etudiant' && (int) $s['etudiant_id'] === $uid): ?>
                <strong>Votre sujet</strong>
            <?php elseif ($s['statut'] === 'reserve'): ?>
                <span class="text-secondary">Déjà réservé</span>
            <?php elseif ($role === 'etudiant'): ?>
                <form method="post" action="reserver.php">
                    <input type="hidden" name="sujet_id" value="<?= (int) $s['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-primary">Réserver</button>
                </form>
            <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php render_foot();