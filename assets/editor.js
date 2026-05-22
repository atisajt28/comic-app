const canvas = document.querySelector("#canvas");
const titleInput = document.querySelector("#comicTitle");
const descriptionInput = document.querySelector("#comicDescription");
const statusText = document.querySelector("#statusText");
const uploadInput = document.querySelector("#imageUpload");
const uploadDrop = document.querySelector("#uploadDrop");
const layersList = document.querySelector("#layersList");
const itemName = document.querySelector("#itemName");
const bubbleText = document.querySelector("#bubbleText");
const fontSize = document.querySelector("#fontSize");

let items = [];
let selectedId = null;
let comicId = new URLSearchParams(window.location.search).get("id") || "";

const canvasSize = { width: 1100, height: 720 };

function uid() {
    return `item-${Date.now()}-${Math.random().toString(16).slice(2)}`;
}

function setStatus(message) {
    statusText.textContent = message;
}

function clamp(value, min, max) {
    return Math.min(Math.max(value, min), max);
}

function selectedItem() {
    return items.find((item) => item.id === selectedId) || null;
}

function addImage(src, name) {
    const nextZ = items.length + 1;
    items.push({
        id: uid(),
        type: "image",
        name: name || "Kép",
        src,
        x: 80 + items.length * 18,
        y: 80 + items.length * 18,
        width: 280,
        height: 190,
        z: nextZ,
    });
    selectedId = items[items.length - 1].id;
    render();
}

function addBubble() {
    const nextZ = items.length + 1;
    items.push({
        id: uid(),
        type: "bubble",
        name: "Szövegbuborék",
        text: "Szia!",
        fontSize: 22,
        x: 180,
        y: 130,
        width: 220,
        height: 140,
        z: nextZ,
    });
    selectedId = items[items.length - 1].id;
    render();
}

function addShape(shape) {
    const nextZ = items.length + 1;
    items.push({
        id: uid(),
        type: "shape",
        shape,
        name: shape === "ellipse" ? "Ellipszis" : "Téglalap",
        x: 220,
        y: 180,
        width: 210,
        height: 130,
        fill: shape === "ellipse" ? "#ffe27a" : "#9ad7ff",
        border: "#151a20",
        z: nextZ,
    });
    selectedId = items[items.length - 1].id;
    render();
}

function normalizeZ() {
    items.sort((a, b) => a.z - b.z).forEach((item, index) => {
        item.z = index + 1;
    });
}

function itemTypeLabel(item) {
    if (item.type === "image") {
        return "Kép";
    }
    if (item.type === "bubble") {
        return "Buborék";
    }
    return item.shape === "ellipse" ? "Ellipszis" : "Téglalap";
}

function render() {
    normalizeZ();
    canvas.innerHTML = "";

    for (const item of items) {
        const node = document.createElement("div");
        node.className = `comic-item ${item.id === selectedId ? "selected" : ""}`;
        node.dataset.id = item.id;
        node.style.left = `${item.x}px`;
        node.style.top = `${item.y}px`;
        node.style.width = `${item.width}px`;
        node.style.height = `${item.height}px`;
        node.style.zIndex = item.z;

        if (item.type === "image") {
            const img = document.createElement("img");
            img.src = item.src;
            img.alt = item.name;
            node.appendChild(img);
        } else if (item.type === "bubble") {
            const bubble = document.createElement("div");
            bubble.className = "bubble";
            bubble.textContent = item.text;
            bubble.style.fontSize = `${item.fontSize || 22}px`;
            node.appendChild(bubble);
        } else {
            const shape = document.createElement("div");
            shape.className = `shape shape-${item.shape || "rect"}`;
            shape.style.background = item.fill || "#9ad7ff";
            shape.style.borderColor = item.border || "#151a20";
            node.appendChild(shape);
        }

        const handle = document.createElement("div");
        handle.className = "resize-handle";
        node.appendChild(handle);

        node.addEventListener("pointerdown", (event) => startDrag(event, item.id));
        handle.addEventListener("pointerdown", (event) => startResize(event, item.id));
        canvas.appendChild(node);
    }

    renderLayers();
    syncInspector();
}

function renderLayers() {
    layersList.innerHTML = "";
    [...items].sort((a, b) => b.z - a.z).forEach((item) => {
        const li = document.createElement("li");
        li.className = item.id === selectedId ? "active" : "";
        li.dataset.id = item.id;

        const label = document.createElement("strong");
        label.textContent = item.name || itemTypeLabel(item);
        const meta = document.createElement("span");
        meta.textContent = `${itemTypeLabel(item)} #${item.z}`;
        li.append(label, meta);

        li.addEventListener("click", () => {
            selectedId = item.id;
            render();
        });
        layersList.appendChild(li);
    });
}

function syncInspector() {
    const item = selectedItem();
    const isBubble = item && item.type === "bubble";
    itemName.disabled = !item;
    bubbleText.disabled = !isBubble;
    fontSize.disabled = !isBubble;
    itemName.value = item ? item.name || "" : "";
    bubbleText.value = isBubble ? item.text : "";
    fontSize.value = isBubble ? item.fontSize || 22 : 22;
}

function startDrag(event, id) {
    if (event.target.classList.contains("resize-handle")) {
        return;
    }
    event.preventDefault();
    selectedId = id;
    const item = selectedItem();
    const startX = event.clientX;
    const startY = event.clientY;
    const originalX = item.x;
    const originalY = item.y;
    event.currentTarget.setPointerCapture(event.pointerId);

    function move(moveEvent) {
        item.x = clamp(originalX + moveEvent.clientX - startX, 0, canvasSize.width - item.width);
        item.y = clamp(originalY + moveEvent.clientY - startY, 0, canvasSize.height - item.height);
        render();
    }

    function end() {
        window.removeEventListener("pointermove", move);
        window.removeEventListener("pointerup", end);
    }

    window.addEventListener("pointermove", move);
    window.addEventListener("pointerup", end);
    render();
}

function startResize(event, id) {
    event.preventDefault();
    event.stopPropagation();
    selectedId = id;
    const item = selectedItem();
    const startX = event.clientX;
    const startY = event.clientY;
    const originalWidth = item.width;
    const originalHeight = item.height;

    function move(moveEvent) {
        item.width = clamp(originalWidth + moveEvent.clientX - startX, 70, canvasSize.width - item.x);
        item.height = clamp(originalHeight + moveEvent.clientY - startY, 50, canvasSize.height - item.y);
        render();
    }

    function end() {
        window.removeEventListener("pointermove", move);
        window.removeEventListener("pointerup", end);
    }

    window.addEventListener("pointermove", move);
    window.addEventListener("pointerup", end);
    render();
}

async function uploadFiles(files) {
    if (!files.length) {
        return;
    }

    const formData = new FormData();
    [...files].forEach((file) => formData.append("images[]", file));
    setStatus("Feltöltés...");

    const response = await fetch("api/upload.php", {
        method: "POST",
        body: formData,
    });
    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.error || "Sikertelen feltöltés.");
    }

    for (const image of data.images || []) {
        addImage(image.src, image.name);
    }

    const warning = data.warnings && data.warnings.length ? ` ${data.warnings.join(" ")}` : "";
    setStatus(`${(data.images || []).length} kép feltöltve.${warning}`);
}

function moveLayer(direction) {
    const item = selectedItem();
    if (!item) {
        return;
    }
    const nextZ = clamp(item.z + direction, 1, items.length);
    const neighbor = items.find((candidate) => candidate !== item && candidate.z === nextZ);
    if (neighbor) {
        neighbor.z = item.z;
        item.z = nextZ;
    }
    normalizeZ();
    render();
}

async function saveComic() {
    setStatus("Mentés...");
    const response = await fetch("api/save_comic.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            id: comicId,
            title: titleInput.value,
            description: descriptionInput.value,
            items,
        }),
    });
    const data = await response.json();
    if (!response.ok) {
        throw new Error(data.error || "Nem sikerült menteni.");
    }
    comicId = data.comic.id;
    history.replaceState(null, "", `editor.php?id=${encodeURIComponent(comicId)}`);
    setStatus("Mentve.");
}

async function loadComic(id) {
    const response = await fetch(`api/get_comic.php?id=${encodeURIComponent(id)}`);
    const data = await response.json();
    if (!response.ok) {
        throw new Error(data.error || "Nem sikerült betölteni.");
    }
    titleInput.value = data.title || "Névtelen képregény";
    descriptionInput.value = data.description || "";
    items = Array.isArray(data.items) ? data.items : [];
    selectedId = items[0]?.id || null;
    render();
    setStatus("Betöltve.");
}

uploadInput.addEventListener("change", () => {
    uploadFiles(uploadInput.files).catch((error) => setStatus(error.message));
    uploadInput.value = "";
});

uploadDrop.addEventListener("dragover", (event) => {
    event.preventDefault();
    uploadDrop.classList.add("drag-over");
});

uploadDrop.addEventListener("dragleave", () => uploadDrop.classList.remove("drag-over"));
uploadDrop.addEventListener("drop", (event) => {
    event.preventDefault();
    uploadDrop.classList.remove("drag-over");
    uploadFiles(event.dataTransfer.files).catch((error) => setStatus(error.message));
});

document.querySelector("#addBubble").addEventListener("click", addBubble);
document.querySelector("#addRect").addEventListener("click", () => addShape("rect"));
document.querySelector("#addEllipse").addEventListener("click", () => addShape("ellipse"));
document.querySelector("#deleteSelected").addEventListener("click", () => {
    items = items.filter((item) => item.id !== selectedId);
    selectedId = items[0]?.id || null;
    render();
});
document.querySelector("#bringForward").addEventListener("click", () => moveLayer(1));
document.querySelector("#sendBackward").addEventListener("click", () => moveLayer(-1));
document.querySelector("#saveComic").addEventListener("click", () => {
    saveComic().catch((error) => setStatus(error.message));
});

itemName.addEventListener("input", () => {
    const item = selectedItem();
    if (item) {
        item.name = itemName.value;
        render();
    }
});

bubbleText.addEventListener("input", () => {
    const item = selectedItem();
    if (item && item.type === "bubble") {
        item.text = bubbleText.value;
        render();
    }
});

fontSize.addEventListener("input", () => {
    const item = selectedItem();
    if (item && item.type === "bubble") {
        item.fontSize = Number(fontSize.value) || 22;
        render();
    }
});

if (comicId) {
    loadComic(comicId).catch((error) => setStatus(error.message));
} else {
    addBubble();
}
