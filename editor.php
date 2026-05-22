<?php
declare(strict_types=1);
require __DIR__ . '/includes/common.php';

$user = current_user();
if (!$user) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Szerkesztő | Comic.com</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php">
            <img src="assets/logo.svg" alt="" class="brand-logo">
            <span>Főoldal</span>
        </a>
        <nav class="nav">
            <a class="nav-link active" href="editor.php">Szerkesztő</a>
            <a class="nav-link" href="viewer.php">Felfedezés</a>
            <a class="nav-link profile-link" href="profile.php">Profilom</a>
        </nav>
    </header>

    <main class="editor-layout">
        <aside class="design-sidebar">
            <section class="comic-title-block">
                <label class="field">
                    <span>Cím</span>
                    <input id="comicTitle" type="text" maxlength="80" value="Új képregény">
                </label>
                <label class="field">
                    <span>Rövid leírás</span>
                    <textarea id="comicDescription" rows="3" maxlength="500" placeholder="Miről szól a képregény?"></textarea>
                </label>
            </section>

            <section class="template-block">
                <h2>Minták:</h2>
                <div class="template-grid" aria-hidden="true">
                    <?php for ($i = 0; $i < 24; $i++): ?><span></span><?php endfor; ?>
                </div>
            </section>

            <section class="brush-block">
                <div class="brush-row">
                    <h2>Ecset:</h2>
                    <button id="addBubble" type="button" title="Szövegbuborék">T</button>
                    <button id="addRect" type="button" title="Téglalap">□</button>
                </div>
                <div class="brush-row">
                    <button id="addEllipse" type="button" title="Ellipszis">○</button>
                    <strong>szín:</strong>
                    <span class="color-chip"></span>
                </div>
            </section>

            <section class="tool-strip">
                <button id="bringForward" type="button" title="Előrébb">↑</button>
                <button id="sendBackward" type="button" title="Hátrébb">↓</button>
                <label class="upload-button" id="uploadDrop">
                    <input id="imageUpload" type="file" accept="image/*" multiple>
                    <span>Kép feltöltése</span>
                </label>
            </section>

            <section class="compact-tools">
                <label class="field">
                    <span>Elem neve</span>
                    <input id="itemName" type="text" maxlength="60" placeholder="Válassz ki egy elemet">
                </label>
                <label class="field">
                    <span>Szöveg</span>
                    <textarea id="bubbleText" rows="3" placeholder="Válassz ki egy buborékot"></textarea>
                </label>
                <label class="field inline-field">
                    <span>Betűméret</span>
                    <input id="fontSize" type="number" min="12" max="72" value="22">
                </label>
                <ol id="layersList" class="layers-list" aria-label="Rétegek"></ol>
                <div class="toolbar-row">
                    <button id="deleteSelected" type="button">Kijelölt törlése</button>
                    <button id="saveComic" class="primary-btn" type="button">Mentés</button>
                </div>
                <p id="statusText" class="status-text" aria-live="polite"></p>
            </section>
        </aside>

        <section class="editor-workspace">
            <div id="canvas" class="comic-canvas" aria-label="Képregény vászon"></div>
        </section>
    </main>

    <script src="assets/editor.js"></script>
</body>
</html>
