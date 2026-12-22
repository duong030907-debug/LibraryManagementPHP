<?php
$basePath = '../../';
$activeAdminPage = 'borrowing';
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/BorrowRecords.php';
require_once __DIR__ . '/../../app/models/Books.php';
$currentUser = requireStaff($basePath);
$model = new BorrowRecords();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = $id ? $model->findVisible($id, (int) $currentUser['id'], true) : null;
if (isset($_GET['id']) && (!$record || $record['status'] !== 'ACTIVE')) {
    showError(404, $basePath, $currentUser);
}
$editing = $record !== null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireFormToken($basePath, $currentUser);
    try {
        if ($editing) {
            $model->change($id, 'edit', '', authPost('dueDate'), trim(authPost('notes')));
        } else {
            $userId = filter_input(INPUT_POST, 'accountId', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $bookId = filter_input(INPUT_POST, 'bookId', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (!$userId || !$bookId) {
                throw new DomainException('Chọn người mượn và sách.');
            }
            $id = $model->create($userId, $bookId, trim(authPost('notes')), true);
        }
        adminNotice('Đã lưu phiếu mượn.', 'detail.php?id=' . $id);
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    }
}
$pageTitle = $editing ? 'Sửa phiếu mượn #' . $id : 'Tạo phiếu mượn';
$formTitle = 'Thông tin phiếu mượn';
$submitLabel = $editing ? 'Lưu thay đổi' : 'Tạo phiếu mượn';
$userOptions = ['' => 'Chọn người mượn'];
$bookOptions = ['' => 'Chọn sách'];
if (!$editing) {
    foreach ((new Users())->search('') as $user) {
        if ($user['active']) {
            $userOptions[$user['id']] = $user['full_name'] . ' (@' . $user['username'] . ')';
        }
    }
    foreach ((new Books())->all() as $book) {
        if ($book['available'] > 0) {
            $bookOptions[$book['id']] = $book['title'] . ' — còn ' . $book['available'];
        }
    }
}
$fields = $editing ? [
    ['name' => 'dueDate', 'label' => 'Hạn trả', 'type' => 'date', 'value' => authPost('dueDate') ?: $record['due_date'], 'required' => true],
] : [
    ['name' => 'accountId', 'label' => 'Người mượn', 'type' => 'select', 'options' => $userOptions, 'value' => authPost('accountId'), 'required' => true],
    ['name' => 'bookId', 'label' => 'Sách', 'type' => 'select', 'options' => $bookOptions, 'value' => authPost('bookId'), 'required' => true],
];
$fields[] = ['name' => 'notes', 'label' => 'Ghi chú', 'type' => 'textarea', 'value' => $_SERVER['REQUEST_METHOD'] === 'POST' ? authPost('notes') : ($record['notes'] ?? ''), 'full' => true];
require __DIR__ . '/../../app/components/admin-start.php';
require __DIR__ . '/../../app/components/admin-form.php';
require __DIR__ . '/../../app/components/admin-end.php';
