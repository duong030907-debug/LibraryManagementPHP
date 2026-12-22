<?php
$basePath = '../../';
$activeAdminPage = 'users';
require __DIR__ . '/../../app/components/admin-demo-data.php';
$user = $demoUsers[(int) ($_GET['id'] ?? 0)] ?? [];
$editing = !empty($user);
$pageTitle = $editing ? 'Sửa tài khoản' : 'Tạo tài khoản';
$formTitle = 'Thông tin tài khoản';
$submitLabel = $editing ? 'Lưu thay đổi' : 'Tạo tài khoản';
$fields = [
    ['name' => 'username', 'label' => 'Tên đăng nhập', 'value' => $user['username'] ?? '', 'required' => true, 'attrs' => 'minlength="3" maxlength="50"' . ($editing ? ' readonly' : '')],
    ['name' => 'fullName', 'label' => 'Họ tên', 'value' => $user['fullName'] ?? '', 'required' => true],
    ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $user['email'] ?? ''],
    ['name' => 'password', 'label' => 'Mật khẩu', 'type' => 'password', 'required' => !$editing, 'attrs' => 'minlength="6" autocomplete="new-password"', 'help' => $editing ? 'Để trống nếu giữ nguyên.' : 'Ít nhất 6 ký tự.'],
    ['name' => 'role', 'label' => 'Vai trò', 'type' => 'select', 'options' => $demoRoles, 'value' => $user['role'] ?? 'STUDENT'],
];
require __DIR__ . '/../../app/components/admin-start.php';
require __DIR__ . '/../../app/components/admin-form.php';
require __DIR__ . '/../../app/components/admin-end.php';
?>
