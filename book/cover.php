<?php

require_once __DIR__ . '/../app/models/Books.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$cover = $id ? (new Books())->cover($id) : null;
if (!$cover || !in_array($cover['cover_type'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
    http_response_code(404);
    exit;
}
header('Content-Type: ' . $cover['cover_type']);
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . strlen($cover['cover_image']));
echo $cover['cover_image'];
