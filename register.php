<?php
declare(strict_types=1);
require __DIR__ . '/includes/common.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $users = load_users();

    if ($name === '' || $email === '' || strlen($password) < 6) {
        $error = 'Adj meg nevet, e-mail címet és legalább 6 karakteres jelszót.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Az e-mail cím nem érvényes.';
    } else {
        foreach ($users as $user) {
            if (($user['email'] ?? '') === $email) {
                $error = 'Ezzel az e-mail címmel már van fiók.';
                break;
            }
        }
    }

    if ($error === '') {
        $id = 'user-' . bin2hex(random_bytes(8));
        $safeName = function_exists('mb_substr') ? mb_substr($name, 0, 60) : substr($name, 0, 60);
        $user = [
            'id' => $id,
            'name' => $safeName,
            'email' => $email,
            'passwordHash' => password_hash($password, PASSWORD_DEFAULT),
            'createdAt' => date(DATE_ATOM),
        ];
        $users[] = $user;
        save_users($users);
        $_SESSION['user'] = ['id' => $id, 'name' => $user['name'], 'email' => $email];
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
    <title>Regisztráció</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php">
            <img src="assets/logo.svg" alt="" class="brand-logo">
            <span>Főoldal</span>
        </a>
        <nav class="nav">
            <a class="nav-link" href="login.php">Bejelentkezés</a>
        </nav>
    </header>
    <main class="auth-page">
        <form class="auth-form" method="post">
            <h1>Regisztráció</h1>
            <?php if ($error !== ''): ?><p class="error-text"><?= h($error) ?></p><?php endif; ?>
            <label class="field"><span>Név</span><input name="name" required maxlength="60"></label>
            <label class="field"><span>E-mail</span><input name="email" type="email" required></label>
            <label class="field"><span>Jelszó</span><input name="password" type="password" required minlength="6"></label>
            <button class="primary-btn" type="submit">Fiók létrehozása</button>
            <a class="ghost-btn" href="login.php">Már van fiókom</a>
        </form>
    </main>
</body>
</html>
