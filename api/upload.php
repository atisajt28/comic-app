<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/common.php';

$user = require_user_json();

$uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
    json_response(['error' => 'A feltöltési mappa nem hozható létre.'], 500);
}

if (empty($_FILES['images'])) {
    json_response(['error' => 'Nincs feltöltött kép.'], 400);
}

$files = $_FILES['images'];
$items = [];
$errors = [];
$count = is_array($files['name']) ? count($files['name']) : 1;
$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];

for ($i = 0; $i < $count; $i++) {
    $name = is_array($files['name']) ? (string)$files['name'][$i] : (string)$files['name'];
    $tmpName = is_array($files['tmp_name']) ? (string)$files['tmp_name'][$i] : (string)$files['tmp_name'];
    $error = is_array($files['error']) ? (int)$files['error'][$i] : (int)$files['error'];

    if ($error !== UPLOAD_ERR_OK) {
        $errors[] = $name . ': feltöltési hiba (' . $error . ')';
        continue;
    }

    if (!is_uploaded_file($tmpName)) {
        $errors[] = $name . ': a feltöltött fájl nem érhető el.';
        continue;
    }

    $imageInfo = @getimagesize($tmpName);
    $mime = $imageInfo['mime'] ?? (function_exists('mime_content_type') ? (mime_content_type($tmpName) ?: '') : '');
    if (!isset($allowed[$mime])) {
        $errors[] = $name . ': csak JPG, PNG, GIF vagy WEBP kép tölthető fel.';
        continue;
    }

    $safeBase = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    $target = $uploadDir . DIRECTORY_SEPARATOR . $safeBase;
    if (move_uploaded_file($tmpName, $target)) {
        $items[] = [
            'name' => $name,
            'src' => 'uploads/' . $safeBase,
        ];
    } else {
        $errors[] = $name . ': nem sikerült áthelyezni a fájlt.';
    }
}

if (!$items && $errors) {
    json_response(['error' => implode(' ', $errors), 'images' => []], 400);
}

json_response(['images' => $items, 'warnings' => $errors]);
