<?php
$basePath = '../../';
$activeAdminPage = 'documents';
require __DIR__ . '/../../app/components/admin-demo-data.php';
$document = $demoDocuments[(int) ($_GET['id'] ?? 0)] ?? [];
$editing = !empty($document);
$pageTitle = $editing ? 'Sửa tài liệu' : 'Upload tài liệu mới';
$formTitle = 'Thông tin tài liệu';
$submitLabel = $editing ? 'Lưu tài liệu' : 'Upload tài liệu';
$fields = [
    ['name' => 'title', 'label' => 'Tiêu đề', 'value' => $document['title'] ?? '', 'required' => true, 'full' => true],
    ['name' => 'author', 'label' => 'Tác giả', 'value' => $document['author'] ?? ''],
    ['name' => 'documentType', 'label' => 'Loại tài liệu', 'type' => 'select', 'options' => $demoDocumentTypes, 'value' => $document['documentType'] ?? 'TEXTBOOK'],
    ['name' => 'description', 'label' => 'Mô tả', 'type' => 'textarea', 'value' => $document['description'] ?? '', 'full' => true],
    ['name' => 'file', 'label' => $editing ? 'Thay tệp (không bắt buộc)' : 'File tài liệu', 'type' => 'file', 'required' => !$editing, 'full' => true, 'attrs' => 'accept=".pdf,.doc,.docx"', 'help' => $editing ? 'Tệp hiện tại: ' . $document['fileName'] : 'PDF, DOC, DOCX — tối đa 50 MB.'],
];
require __DIR__ . '/../../app/components/admin-start.php';
require __DIR__ . '/../../app/components/admin-form.php';
require __DIR__ . '/../../app/components/admin-end.php';
?>
