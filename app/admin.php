<?php

require_once __DIR__ . '/page.php';

function requireStaff(string $basePath, bool $adminOnly = false): array
{
    $user = requireUser($basePath);
    if (!authCanManage($user) || ($adminOnly && $user['role'] !== 'ADMIN')) {
        showError(403, $basePath, $user);
    }
    return $user;
}

function adminNotice(string $message, string $location = 'index.php'): void
{
    $_SESSION['admin_notice'] = $message;
    authRedirect($location);
}
