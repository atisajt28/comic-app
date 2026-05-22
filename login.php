<?php
declare(strict_types=1);
require __DIR__ . '/includes/common.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $users = load_users();
    $matched = null;

    foreach ($users as $user) {
        if (($user['email'] ?? '') === $email) {
            $matched = $user;
            break;
        }
    }

    if (!$matched || !password_verify($password, (string)($matched['passwordHash'] ?? ''))) {
        $error = 'Hibás e-mail cím vagy jelszó.';
    } else {
        $_SESSION['user'] = [
            'id' => $matched['id'],
            'name' => $matched['name'],
            'email' => $matched['email'],
        ];
        header('Location: editor.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bejelentkezés</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php">
            <img src="assets/logo.svg" alt="" class="brand-logo">
            <span>Főoldal</span>
        </a>
        <nav class="nav">
            <a class="nav-link" href="register.php">Regisztráció</a>
        </nav>
    </header>
    <main class="auth-page">
        <form class="auth-form" method="post">
            <h1>Bejelentkezés</h1>
            <?php if ($error !== ''): ?><p class="error-text"><?= h($error) ?></p><?php endif; ?>
            <label class="field"><span>E-mail</span><input name="email" type="email" required></label>
            <label class="field"><span>Jelszó</span><input name="password" type="password" required></label>
            <button class="primary-btn" type="submit">Belépés</button>
            <a class="ghost-btn" href="register.php">Új fiók</a>
        </form>
    </main>
</body>
</html>
