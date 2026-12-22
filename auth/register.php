<?php

require_once __DIR__ . '/../app/auth.php';

$currentUser = authCurrentUser();
if ($currentUser !== null) {
    authRedirect(authCanManage($currentUser) ? '../admin/index.php' : '../index.php');
}

$pageTitle = 'Đăng ký tài khoản — Thư Viện Sách';
$basePath = '../';
$bootstrapOnly = true;
$isRegister = true;
$error = '';
$success = '';
$username = '';
$fullName = '';
$email = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = trim(authPost('username'));
    $fullName = trim(authPost('fullName'));
    $email = trim(authPost('email'));
    if (!authValidToken()) {
        $error = 'Phiên làm việc đã hết hạn. Vui lòng thử lại.';
    } else {
        try {
            (new Users())->register($username, authPost('password'), $fullName, $email);
            $_SESSION['auth_success'] = 'Đăng ký thành công. Hãy đăng nhập.';
            authRedirect('login.php');
        } catch (DomainException $e) {
            $error = $e->getMessage();
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            $error = 'Không thể đăng ký lúc này. Vui lòng thử lại.';
        }
    }
}

require __DIR__ . '/../app/components/auth-form.php';
