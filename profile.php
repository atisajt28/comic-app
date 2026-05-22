<?php
declare(strict_types=1);
require __DIR__ . '/includes/common.php';

$user = current_user();
if (!$user) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';
$users = load_users();
$fullUser = null;
foreach ($users as $candidate) {
    if (($candidate['id'] ?? '') === $user['id']) {
        $fullUser = $candidate;
        break;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $fullUser) {
    $oldPassword = (string)($_POST['old_password'] ?? '');
    $newPassword = (string)($_POST['new_password'] ?? '');
    if (!password_verify($oldPassword, (string)($fullUser['passwordHash'] ?? ''))) {
        $error = 'A régi jelszó nem jó.';
    } elseif (strlen($newPassword) < 6) {
        $error = 'Az új jelszó legalább 6 karakter legyen.';
    } else {
        foreach ($users as &$candidate) {
            if (($candidate['id'] ?? '') === $user['id']) {
                $candidate['passwordHash'] = password_hash($newPassword, PASSWORD_DEFAULT);
                break;
            }
        }
        unset($candidate);
        save_users($users);
        $message = 'Jelszó frissítve.';
    }
}

$createdAt = (string)($fullUser['createdAt'] ?? '');
$createdLabel = $createdAt !== '' ? date('Y.m.d. H:i:s', strtotime($createdAt)) : '-';
?>
<!doctype html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profilom | Comic.com</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php">
            <img src="assets/logo.svg" alt="" class="brand-logo">
            <span>Főoldal</span>
        </a>
        <nav class="nav">
            <a class="nav-link" href="editor.php">Szerkesztő</a>
            <a class="nav-link" href="viewer.php">Felfedezés</a>
            <a class="nav-link active profile-link" href="profile.php">Profilom</a>
        </nav>
    </header>

    <main class="profile-page">
        <section class="profile-panel">
            <div class="profile-copy">
                <h1>Üdvözöllek, <?= h($user['name']) ?>!</h1>
                <div class="profile-info-row"><strong>Email:</strong><span><?= h($user['email']) ?></span></div>
                <div class="profile-info-row"><strong>Regisztráció:</strong><span><?= h($createdLabel) ?></span></div>

                <form method="post" class="password-form">
                    <h2>Jelszó megváltoztatása:</h2>
                    <?php if ($error !== ''): ?><p class="error-text"><?= h($error) ?></p><?php endif; ?>
                    <?php if ($message !== ''): ?><p class="success-text"><?= h($message) ?></p><?php endif; ?>
                    <input name="old_password" type="password" placeholder="Régi jelszó:" required>
                    <input name="new_password" type="password" placeholder="Új jelszó:" required minlength="6">
                    <button class="big-pill-btn small-pill" type="submit">Mentés</button>
                </form>
            </div>
            <div class="profile-visual">
                <div class="avatar-standin"></div>
                <a class="big-pill-btn small-pill" href="logout.php"><?= h($user['name']) ?></a>
            </div>
        </section>
    </main>
</body>
</html>
