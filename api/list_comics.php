<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/common.php';

$dataDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'comics';
$comics = [];

if (is_dir($dataDir)) {
    foreach (glob($dataDir . DIRECTORY_SEPARATOR . '*.json') ?: [] as $file) {
        $data = json_decode((string)file_get_contents($file), true);
        if (!is_array($data)) {
            continue;
        }
        $ratings = is_array($data['ratings'] ?? null) ? $data['ratings'] : [];
        $values = array_map('intval', array_values($ratings));
        $average = $values ? round(array_sum($values) / count($values), 1) : 0;
        $comics[] = [
            'id' => (string)($data['id'] ?? basename($file, '.json')),
            'title' => (string)($data['title'] ?? 'Névtelen képregény'),
            'description' => (string)($data['description'] ?? ''),
            'ownerName' => (string)($data['ownerName'] ?? 'Ismeretlen'),
            'updatedAt' => (string)($data['updatedAt'] ?? ''),
            'averageRating' => $average,
            'ratingCount' => count($values),
        ];
    }
}

usort($comics, static fn(array $a, array $b): int => strcmp($b['updatedAt'], $a['updatedAt']));

json_response(['comics' => $comics]);
