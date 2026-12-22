<?php
$basePath = '../../';
$activeAdminPage = 'users';
require_once __DIR__ . '/../../app/admin.php';
$currentUser = requireStaff($basePath, true);
$model = new Users();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$user = $id ? $model->find($id) : null;
if (isset($_GET['id']) && !$user) {
    showError(404, $basePath, $currentUser);
}
$editing = $user !== null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireFormToken($basePath, $currentUser);
    $user = ['username' => $editing ? $user['username'] : authPost('username'), 'full_name' => authPost('fullName'),
        'email' => authPost('email'), 'role' => authPost('role')];
    try {
        $model->save($id ?: null, $user['username'], authPost('password'), $user['full_name'], $user['email'],
            $user['role'], (int) $currentUser['id']);
        adminNotice('Đã lưu tài khoản.');
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    }
}
$pageTitle = $editing ? 'Sửa tài khoản' : 'Tạo tài khoản';
$formTitle = 'Thông tin tài khoản';
$submitLabel = $editing ? 'Lưu thay đổi' : 'Tạo tài khoản';
$fields = [
    ['name' => 'username', 'label' => 'Tên đăng nhập', 'value' => $user['username'] ?? '', 'required' => true, 'attrs' => 'minlength="3" maxlength="50"' . ($editing ? ' readonly' : '')],
    ['name' => 'fullName', 'label' => 'Họ tên', 'value' => $user['full_name'] ?? '', 'required' => true],
    ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $user['email'] ?? ''],
    ['name' => 'password', 'label' => 'Mật khẩu', 'type' => 'password', 'required' => !$editing, 'attrs' => 'minlength="6" autocomplete="new-password"', 'help' => $editing ? 'Để trống nếu giữ nguyên.' : 'Ít nhất 6 ký tự.'],
    ['name' => 'role', 'label' => 'Vai trò', 'type' => 'select', 'options' => $id === (int) $currentUser['id']
        ? ['ADMIN' => Users::ROLES['ADMIN']] : Users::ROLES, 'value' => $user['role'] ?? 'STUDENT'],
];
require __DIR__ . '/../../app/components/admin-start.php';
require __DIR__ . '/../../app/components/admin-form.php';
require __DIR__ . '/../../app/components/admin-end.php';
?>
