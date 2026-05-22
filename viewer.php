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
    <title>Felfedezés | Comic.com</title>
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
            <a class="nav-link active" href="viewer.php">Felfedezés</a>
            <?php if ($user): ?>
                <a class="nav-link profile-link" href="profile.php">Profilom</a>
            <?php else: ?>
                <a class="nav-link profile-link" href="login.php">Profilom</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="discover-page">
        <section class="discover-list-panel">
            <h2>Képregények</h2>
            <div id="comicList" class="comic-list"></div>
        </section>

        <section class="discover-detail">
            <div id="coverPanel" class="cover-panel"></div>
            <article class="comic-detail-copy">
                <h1 id="viewerTitle">Válassz egy képregényt</h1>
                <p id="viewerMeta" class="viewer-meta"></p>
                <p id="viewerDescription" class="viewer-description"></p>
                <div id="ratingPanel" class="rating-panel hidden">
                    <strong>Értékelés</strong>
                    <span id="ratingSummary">Még nincs értékelés</span>
                    <div id="stars" class="stars" aria-label="Értékelés 5 csillaggal"></div>
                    <p id="ratingStatus" class="status-text"></p>
                </div>
                <div class="detail-actions">
                    <button id="readButton" class="big-pill-btn read-pill" type="button">Olvasás</button>
                    <a id="editLink" class="ghost-btn hidden" href="editor.php">Szerkesztés</a>
                </div>
                <div id="chapterGrid" class="chapter-grid" aria-label="Fejezetek"></div>
            </article>
        </section>

        <section id="readerArea" class="reader-area hidden">
            <div id="viewerCanvas" class="comic-canvas viewer-canvas"></div>
        </section>
    </main>

    <script src="assets/viewer.js"></script>
</body>
</html>
