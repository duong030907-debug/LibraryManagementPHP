<?php
$basePath = '../../';
$activeAdminPage = 'borrowing';
require __DIR__ . '/../../app/components/admin-demo-data.php';
$id = (int) ($_GET['id'] ?? 0);
$record = $demoBorrows[$id] ?? [];
$editing = !empty($record);
$pageTitle = $editing ? 'Sửa phiếu mượn #' . $id : 'Tạo phiếu mượn';
$formTitle = 'Thông tin phiếu mượn';
$submitLabel = $editing ? 'Lưu thay đổi' : 'Tạo phiếu mượn';
$userOptions = [];
$bookOptions = [];
foreach ($demoUsers as $userId => $user) if ($user['active'] && $user['role'] !== 'ADMIN') $userOptions[$userId] = $user['fullName'] . ' (@' . $user['username'] . ')';
foreach ($demoBooks as $bookId => $book) if ($book['availableCopies'] > 0) $bookOptions[$bookId] = $book['title'] . ' — còn ' . $book['availableCopies'];
$fields = $editing ? [
    ['name' => 'dueDate', 'label' => 'Hạn trả', 'type' => 'date', 'value' => $record['dueDate'], 'required' => true],
] : [
    ['name' => 'accountId', 'label' => 'Người mượn', 'type' => 'select', 'options' => $userOptions, 'required' => true],
    ['name' => 'bookId', 'label' => 'Sách', 'type' => 'select', 'options' => $bookOptions, 'required' => true],
];
$fields[] = ['name' => 'notes', 'label' => 'Ghi chú', 'type' => 'textarea', 'value' => $record['notes'] ?? '', 'full' => true];
require __DIR__ . '/../../app/components/admin-start.php';
require __DIR__ . '/../../app/components/admin-form.php';
require __DIR__ . '/../../app/components/admin-end.php';
?>
