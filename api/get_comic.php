<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/common.php';

$id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_GET['id'] ?? ''));
if ($id === '') {
    json_response(['error' => 'Hiányzó azonosító.'], 400);
}

$file = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'comics' . DIRECTORY_SEPARATOR . $id . '.json';
if (!is_file($file)) {
    json_response(['error' => 'Nem található képregény.'], 404);
}

header('Content-Type: application/json; charset=utf-8');
readfile($file);
