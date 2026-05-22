const list = document.querySelector("#comicList");
const viewerCanvas = document.querySelector("#viewerCanvas");
const viewerTitle = document.querySelector("#viewerTitle");
const viewerMeta = document.querySelector("#viewerMeta");
const viewerDescription = document.querySelector("#viewerDescription");
const editLink = document.querySelector("#editLink");
const coverPanel = document.querySelector("#coverPanel");
const chapterGrid = document.querySelector("#chapterGrid");
const readButton = document.querySelector("#readButton");
const readerArea = document.querySelector("#readerArea");
const ratingPanel = document.querySelector("#ratingPanel");
const ratingSummary = document.querySelector("#ratingSummary");
const ratingStatus = document.querySelector("#ratingStatus");
const stars = document.querySelector("#stars");

let activeComic = null;

function ratingText(average, count) {
    if (!count) {
        return "Még nincs értékelés";
    }
    return `${average} / 5 (${count} értékelés)`;
}

function drawItem(item) {
    const node = document.createElement("div");
    node.className = "comic-item";
    node.style.left = `${item.x}px`;
    node.style.top = `${item.y}px`;
    node.style.width = `${item.width}px`;
    node.style.height = `${item.height}px`;
    node.style.zIndex = item.z;

    if (item.type === "image") {
        const img = document.createElement("img");
        img.src = item.src;
        img.alt = item.name || "Kép";
        node.appendChild(img);
    } else if (item.type === "bubble") {
        const bubble = document.createElement("div");
        bubble.className = "bubble";
        bubble.textContent = item.text || "";
        bubble.style.fontSize = `${item.fontSize || 22}px`;
        node.appendChild(bubble);
    } else {
        const shape = document.createElement("div");
        shape.className = `shape shape-${item.shape || "rect"}`;
        shape.style.background = item.fill || "#9ad7ff";
        shape.style.borderColor = item.border || "#151a20";
        node.appendChild(shape);
    }

    return node;
}

function drawStars(myRating) {
    stars.innerHTML = "";
    for (let value = 1; value <= 5; value++) {
        const button = document.createElement("button");
        button.type = "button";
        button.className = value <= myRating ? "star active" : "star";
        button.textContent = "★";
        button.title = `${value} csillag`;
        button.addEventListener("click", () => rateComic(value));
        stars.appendChild(button);
    }
}

function drawComic(comic) {
    activeComic = comic;
    viewerTitle.textContent = comic.title || "Névtelen képregény";
    viewerMeta.textContent = `Készítette: ${comic.ownerName || "Ismeretlen"}`;
    viewerDescription.textContent = comic.description || "Nincs megadva leírás.";
    editLink.href = `editor.php?id=${encodeURIComponent(comic.id)}`;
    editLink.classList.remove("hidden");
    ratingPanel.classList.remove("hidden");
    ratingStatus.textContent = "";
    readerArea.classList.add("hidden");

    const ratings = comic.ratings && typeof comic.ratings === "object" ? Object.values(comic.ratings).map(Number) : [];
    const average = ratings.length ? Math.round((ratings.reduce((sum, value) => sum + value, 0) / ratings.length) * 10) / 10 : 0;
    ratingSummary.textContent = ratingText(average, ratings.length);
    drawStars(0);

    const items = Array.isArray(comic.items) ? comic.items : [];
    const firstImage = items.find((item) => item.type === "image");
    coverPanel.innerHTML = "";
    if (firstImage) {
        const img = document.createElement("img");
        img.src = firstImage.src;
        img.alt = firstImage.name || comic.title || "Borító";
        coverPanel.appendChild(img);
    } else {
        const placeholder = document.createElement("div");
        placeholder.className = "cover-placeholder";
        placeholder.textContent = comic.title || "Comic.com";
        coverPanel.appendChild(placeholder);
    }

    chapterGrid.innerHTML = "";
    const chapterCount = Math.max(1, Math.min(12, Math.ceil(items.length / 2) || 1));
    for (let i = 1; i <= chapterCount; i++) {
        const chapter = document.createElement("button");
        chapter.type = "button";
        chapter.className = "chapter-button";
        chapter.textContent = `${i}. fejezet`;
        chapter.addEventListener("click", showReader);
        chapterGrid.appendChild(chapter);
    }

    viewerCanvas.innerHTML = "";
    items.sort((a, b) => a.z - b.z).forEach((item) => {
        viewerCanvas.appendChild(drawItem(item));
    });
}

function showReader() {
    readerArea.classList.remove("hidden");
    readerArea.scrollIntoView({ behavior: "smooth", block: "start" });
}

async function rateComic(rating) {
    if (!activeComic) {
        return;
    }

    ratingStatus.textContent = "Értékelés mentése...";
    const response = await fetch("api/rate_comic.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: activeComic.id, rating }),
    });
    const data = await response.json();
    if (!response.ok) {
        ratingStatus.textContent = data.error || "Nem sikerült értékelni.";
        return;
    }
    ratingSummary.textContent = ratingText(data.averageRating, data.ratingCount);
    drawStars(data.myRating);
    ratingStatus.textContent = "Értékelés mentve.";
}

async function loadComic(id) {
    const response = await fetch(`api/get_comic.php?id=${encodeURIComponent(id)}`);
    const data = await response.json();
    if (!response.ok) {
        throw new Error(data.error || "Nem sikerült betölteni.");
    }
    drawComic(data);
}

function createComicCard(comic) {
    const button = document.createElement("button");
    button.className = "comic-card";
    button.type = "button";

    const title = document.createElement("strong");
    title.textContent = comic.title;
    const owner = document.createElement("span");
    owner.textContent = `Készítette: ${comic.ownerName || "Ismeretlen"}`;
    const rating = document.createElement("span");
    rating.textContent = ratingText(comic.averageRating, comic.ratingCount);
    const description = document.createElement("small");
    description.textContent = comic.description || "Nincs megadva leírás.";

    button.append(title, owner, rating, description);
    button.addEventListener("click", () => loadComic(comic.id));
    return button;
}

async function loadList() {
    const response = await fetch("api/list_comics.php");
    const data = await response.json();
    const comics = Array.isArray(data.comics) ? data.comics : [];

    list.innerHTML = "";
    if (!comics.length) {
        const empty = document.createElement("p");
        empty.className = "status-text";
        empty.textContent = "Még nincs mentett képregény.";
        list.appendChild(empty);
        return;
    }

    comics.forEach((comic) => list.appendChild(createComicCard(comic)));

    const requestedId = new URLSearchParams(window.location.search).get("id");
    loadComic(requestedId || comics[0].id);
}

loadList().catch((error) => {
    list.innerHTML = "";
    const message = document.createElement("p");
    message.className = "status-text";
    message.textContent = error.message;
    list.appendChild(message);
});

readButton.addEventListener("click", showReader);
