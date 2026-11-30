<?php
declare(strict_types=1);

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/lang.php';

$erreur = isset($_GET['timeout']) ? t('err_timeout') : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $erreur = t('err_invalid');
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
        $erreur = t('err_invalid');
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(get_lang(), ENT_QUOTES, 'UTF-8') ?>" data-bs-theme="<?= htmlspecialchars(get_theme(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(t('login_title'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-sm w-100" style="max-width: 420px;">
        <div class="card-body p-4">
            <h1 class="h4 mb-3 text-center"><?= htmlspecialchars(t('login_title'), ENT_QUOTES, 'UTF-8') ?></h1>

            <?php if ($erreur !== ''): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label for="email" class="form-label"><?= htmlspecialchars(t('email'), ENT_QUOTES, 'UTF-8') ?></label>
                    <input type="email" class="form-control" id="email" name="email" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label"><?= htmlspecialchars(t('password'), ENT_QUOTES, 'UTF-8') ?></label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                    <label class="form-check-label" for="remember"><?= htmlspecialchars(t('remember'), ENT_QUOTES, 'UTF-8') ?></label>
                </div>
                <button type="submit" class="btn btn-primary w-100"><?= htmlspecialchars(t('login_btn'), ENT_QUOTES, 'UTF-8') ?></button>
            </form>
        </div>
    </div>
</main>
</body>
</html>