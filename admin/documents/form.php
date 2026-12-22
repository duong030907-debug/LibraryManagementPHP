<?php
$basePath = '../../';
$activeAdminPage = 'documents';
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/Documents.php';
$currentUser = requireStaff($basePath);
$model = new Documents();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$document = $id ? $model->find($id) : null;
if (isset($_GET['id']) && !$document) {
    showError(404, $basePath, $currentUser);
}
$editing = $document !== null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireFormToken($basePath, $currentUser);
    $document = array_merge($document ?? [], ['title' => trim(authPost('title')), 'author' => trim(authPost('author')),
        'description' => trim(authPost('description')), 'document_type' => authPost('documentType')]);
    try {
        $model->upload((int) $currentUser['id'], $document['title'], $document['author'], $document['description'],
            $document['document_type'], $_FILES['file'] ?? [], $id ?: null);
        adminNotice('Đã lưu tài liệu.');
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    }
}
$pageTitle = $editing ? 'Sửa tài liệu' : 'Upload tài liệu mới';
$formTitle = 'Thông tin tài liệu';
$submitLabel = $editing ? 'Lưu tài liệu' : 'Upload tài liệu';
$fields = [
    ['name' => 'title', 'label' => 'Tiêu đề', 'value' => $document['title'] ?? '', 'required' => true, 'full' => true],
    ['name' => 'author', 'label' => 'Tác giả', 'value' => $document['author'] ?? ''],
    ['name' => 'documentType', 'label' => 'Loại tài liệu', 'type' => 'select', 'options' => Documents::TYPES, 'value' => $document['document_type'] ?? 'TEXTBOOK'],
    ['name' => 'description', 'label' => 'Mô tả', 'type' => 'textarea', 'value' => $document['description'] ?? '', 'full' => true],
    ['name' => 'file', 'label' => $editing ? 'Thay tệp (không bắt buộc)' : 'File tài liệu', 'type' => 'file', 'required' => !$editing, 'full' => true, 'attrs' => 'accept=".pdf,.doc,.docx"', 'help' => $editing ? 'Tệp hiện tại: ' . $document['file_name'] : 'PDF, DOC, DOCX — tối đa 50 MB.'],
];
require __DIR__ . '/../../app/components/admin-start.php';
require __DIR__ . '/../../app/components/admin-form.php';
require __DIR__ . '/../../app/components/admin-end.php';
