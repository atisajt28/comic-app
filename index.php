<?php
declare(strict_types=1);
require __DIR__ . '/includes/common.php';

$user = current_user();
?>
<!doctype html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Főoldal | Comic.com</title>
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
            <?php if ($user): ?>
                <a class="nav-link active profile-link" href="profile.php">Profilom</a>
            <?php else: ?>
                <a class="nav-link active profile-link" href="login.php">Profilom</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="home-page">
        <section class="welcome-card">
            <div class="welcome-about">
                <h1>Kik vagyunk?</h1>
                <p>
                    A Comic.com egy online képregény műhely, ahol saját képeidből, alakzatokból
                    és szövegbuborékokból készíthetsz történeteket. Mentsd el a munkáidat,
                    fedezd fel mások képregényeit, és értékeld őket 5 csillaggal.
                </p>
            </div>
            <div class="welcome-action">
                <h2>Üdvözlet nálunk!</h2>
                <p>Jelentkezz be, vagy regisztrálj az alábbi gombra kattintva!</p>
                <a class="big-pill-btn" href="<?= $user ? 'editor.php' : 'login.php' ?>">Tovább</a>
            </div>
        </section>
    </main>
</body>
</html>
