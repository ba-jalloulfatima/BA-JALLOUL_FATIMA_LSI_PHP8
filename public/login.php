<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/../config/database.php';

$erreur = isset($_GET['timeout']) ? 'Session expirée, veuillez vous reconnecter.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $erreur = 'Identifiants invalides.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, nom, password_hash, role FROM users WHERE email = :email'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']       = (int) $user['id'];
            $_SESSION['nom']           = $user['nom'];
            $_SESSION['role']          = $user['role'];
            $_SESSION['last_activity'] = time();

            if (!empty($_POST['remember'])) {
                $token = bin2hex(random_bytes(32));
                $hash  = hash('sha256', $token);

                $upd = $pdo->prepare(
                    'UPDATE users SET remember_token = :h WHERE id = :id'
                );
                $upd->execute(['h' => $hash, 'id' => $user['id']]);

                setcookie('remember_me', $token, [
                    'expires'  => time() + 7 * 24 * 3600,
                    'path'     => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }

            header('Location: index.php');
            exit;
        }
        $erreur = 'Identifiants invalides.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Connexion</title></head>
<body>
<h1>Connexion</h1>
<?php if ($erreur !== ''): ?>
    <p style="color:red"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form method="post">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br>
    <label><input type="checkbox" name="remember" value="1"> Se souvenir de moi</label><br>
    <button type="submit">Se connecter</button>
</form>
</body>
</html>