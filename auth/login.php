<?php

require_once __DIR__ . '/../app/auth.php';

$currentUser = authCurrentUser();
if ($currentUser !== null) {
    authRedirect(authCanManage($currentUser) ? '../admin/index.php' : '../index.php');
}

$pageTitle = 'Đăng nhập — Thư Viện Sách';
$basePath = '../';
$bootstrapOnly = true;
$isRegister = false;
$error = '';
$success = $_SESSION['auth_success'] ?? '';
unset($_SESSION['auth_success']);
$username = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = trim(authPost('username'));
    if (!authValidToken()) {
        $error = 'Phiên làm việc đã hết hạn. Vui lòng thử lại.';
    } else {
        try {
            $user = (new Users())->authenticate($username, authPost('password'));
            if ($user === null) {
                $error = 'Tên đăng nhập hoặc mật khẩu không đúng';
            } else {
                authLogin((int) $user['id']);
                authRedirect(authCanManage($user) ? '../admin/index.php' : '../index.php');
            }
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $error = 'Không thể đăng nhập lúc này. Vui lòng thử lại.';
        }
    }
}

require __DIR__ . '/../app/components/auth-form.php';
