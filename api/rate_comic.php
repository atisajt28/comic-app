<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/common.php';

$user = require_user_json();
$raw = file_get_contents('php://input');
$payload = json_decode($raw ?: '', true);

if (!is_array($payload)) {
    json_response(['error' => 'Hibás JSON.'], 400);
}

$id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($payload['id'] ?? ''));
$rating = (int)($payload['rating'] ?? 0);

if ($id === '' || $rating < 1 || $rating > 5) {
    json_response(['error' => 'Válassz 1 és 5 közötti értékelést.'], 400);
}

$file = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'comics' . DIRECTORY_SEPARATOR . $id . '.json';
$comic = read_json_file($file, []);
if (!$comic) {
    json_response(['error' => 'Nem található képregény.'], 404);
}

if (($comic['ownerId'] ?? '') === $user['id']) {
    json_response(['error' => 'A saját munkádat nem értékelheted.'], 403);
}

$ratings = is_array($comic['ratings'] ?? null) ? $comic['ratings'] : [];
$ratings[$user['id']] = $rating;
$comic['ratings'] = $ratings;
$comic['updatedAt'] = $comic['updatedAt'] ?? date(DATE_ATOM);
write_json_file($file, $comic);

$values = array_map('intval', array_values($ratings));
json_response([
    'ok' => true,
    'averageRating' => round(array_sum($values) / count($values), 1),
    'ratingCount' => count($values),
    'myRating' => $rating,
]);
