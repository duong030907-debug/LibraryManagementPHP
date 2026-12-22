<?php
require_once __DIR__ . '/../app/page.php';
require_once __DIR__ . '/../app/models/Documents.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$document = $id ? (new Documents())->download($id) : null;
if (!$document) {
    showError(404, '../', authCurrentUser());
}
$mime = in_array($document['content_type'], Documents::MIME_TYPES, true)
    ? $document['content_type'] : 'application/octet-stream';
$isInline = $mime === 'application/pdf' && queryText('download') !== '1';
header('Content-Type: ' . $mime);
header('Content-Disposition: ' . ($isInline ? 'inline' : 'attachment') . "; filename*=UTF-8''" . rawurlencode($document['file_name']));
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . strlen($document['file_data']));
header('Cache-Control: no-store');
echo $document['file_data'];
