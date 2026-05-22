<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/common.php';

$user = require_user_json();

$raw = file_get_contents('php://input');
$payload = json_decode($raw ?: '', true);

if (!is_array($payload)) {
    json_response(['error' => 'Hibás JSON.'], 400);
}

$title = trim((string)($payload['title'] ?? 'Névtelen képregény'));
$description = trim((string)($payload['description'] ?? ''));
$items = $payload['items'] ?? [];
$id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($payload['id'] ?? ''));

if ($id === '') {
    $id = date('Ymd-His') . '-' . bin2hex(random_bytes(3));
}

if (!is_array($items)) {
    json_response(['error' => 'Hibás elem lista.'], 400);
}

$safeTitle = $title !== '' ? $title : 'Névtelen képregény';
$safeTitle = function_exists('mb_substr') ? mb_substr($safeTitle, 0, 80) : substr($safeTitle, 0, 80);
$safeDescription = function_exists('mb_substr') ? mb_substr($description, 0, 500) : substr($description, 0, 500);

$dataDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'comics';
if (!is_dir($dataDir) && !mkdir($dataDir, 0775, true)) {
    json_response(['error' => 'A mentési mappa nem hozható létre.'], 500);
}

$target = $dataDir . DIRECTORY_SEPARATOR . $id . '.json';
$existing = read_json_file($target, []);
if ($existing && isset($existing['ownerId']) && ($existing['ownerId'] ?? '') !== $user['id']) {
    json_response(['error' => 'Csak a saját képregényedet szerkesztheted.'], 403);
}

$comic = [
    'id' => $id,
    'title' => $safeTitle,
    'description' => $safeDescription,
    'ownerId' => $existing['ownerId'] ?? $user['id'],
    'ownerName' => $existing['ownerName'] ?? $user['name'],
    'updatedAt' => date(DATE_ATOM),
    'canvas' => [
        'width' => 1100,
        'height' => 720,
    ],
    'items' => array_values($items),
    'ratings' => $existing['ratings'] ?? [],
];

write_json_file($target, $comic);

json_response(['ok' => true, 'comic' => $comic]);
