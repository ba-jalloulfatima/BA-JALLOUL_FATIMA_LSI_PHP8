<?php
declare(strict_types=1);
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/navbar.php';
require_once __DIR__ . '/../config/preferences.php';


$role = $_SESSION['role'];
$uid  = $_SESSION['user_id'];

$statut = $_GET['statut'] ?? '';
if (!in_array($statut, ['disponible', 'reserve'], true)) {
    $statut = '';
}
$motcle = trim($_GET['motcle'] ?? '');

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
$cle = $_GET['msg'] ?? '';
$msg = is_string($cle) ? ($messages[$cle] ?? '') : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Catalogue des sujets</title></head>
<body>
    <?php render_navbar();?>
<h1>Catalogue des sujets PFE</h1>
<p><a href="index.php">Accueil</a>
<?php if ($role === 'encadrant'): ?>
 | <a href="publier.php">Publier un sujet</a>
<?php elseif ($role === 'etudiant'): ?>
 | <a href="mon_sujet.php">Mon sujet</a>
<?php endif; ?>
 | <a href="logout.php">Se déconnecter</a>
</p>

<?php if ($msg !== ''): ?>
    <p style="color:green"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="get">
    <select name="statut">
        <option value="">Tous les statuts</option>
        <option value="disponible" <?= $statut === 'disponible' ? 'selected' : '' ?>>Disponible</option>
        <option value="reserve" <?= $statut === 'reserve' ? 'selected' : '' ?>>Réservé</option>
    </select>
    <input type="text" name="motcle" placeholder="Technologie (ex: PHP)"
           value="<?= htmlspecialchars($motcle, ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Filtrer</button>
</form>

<table border="1" cellpadding="6">
    <tr>
        <th>Titre</th><th>Description</th><th>Technologies</th>
        <th>Encadrant</th><th>Statut</th><th>Action</th>
    </tr>
    <?php foreach ($sujets as $s): ?>
    <tr>
        <td><?= htmlspecialchars($s['titre'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($s['description'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($s['technologies'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($s['encadrant'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($s['statut'], ENT_QUOTES, 'UTF-8') ?></td>
        <td>
        <?php if ($role === 'encadrant' && (int) $s['encadrant_id'] === $uid && $s['statut'] === 'disponible'): ?>
            <a href="modifier.php?id=<?= (int) $s['id'] ?>">Modifier</a>
            <form method="post" action="supprimer.php" style="display:inline"
                  onsubmit="return confirm('Supprimer ce sujet ?');">
                <input type="hidden" name="sujet_id" value="<?= (int) $s['id'] ?>">
                <button type="submit">Supprimer</button>
            </form>
        <?php elseif ($s['statut'] === 'reserve' && $role === 'etudiant' && (int) $s['etudiant_id'] === $uid): ?>
            Votre sujet
        <?php elseif ($s['statut'] === 'reserve'): ?>
            Déjà réservé
        <?php elseif ($role === 'etudiant'): ?>
            <form method="post" action="reserver.php">
                <input type="hidden" name="sujet_id" value="<?= (int) $s['id'] ?>">
                <button type="submit">Réserver</button>
            </form>
        <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>