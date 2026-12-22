<?php

require_once __DIR__ . '/models/Users.php';

function authStart(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start([
            'use_strict_mode' => true,
            'cookie_httponly' => true,
            'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'cookie_samesite' => 'Lax',
        ]);
    }
}

function authCurrentUser(): ?array
{
    authStart();
    $id = $_SESSION['user_id'] ?? null;
    if (!is_int($id)) {
        return null;
    }
    $user = (new Users())->findActive($id);
    if ($user === null) {
        unset($_SESSION['user_id']);
    }
    return $user;
}

function authCanManage(?array $user): bool
{
    return in_array($user['role'] ?? '', ['ADMIN', 'LIBRARIAN'], true);
}

function authToken(): string
{
    authStart();
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function authValidToken(): bool
{
    $token = $_POST['csrf_token'] ?? null;
    return is_string($token) && hash_equals(authToken(), $token);
}

function authPost(string $field): string
{
    $value = $_POST[$field] ?? '';
    return is_string($value) ? $value : '';
}

function authLogin(int $id): void
{
    authStart();
    session_regenerate_id(true);
    $_SESSION = ['user_id' => $id];
}

function authLogout(): void
{
    authStart();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'],
        ]);
    }
    session_destroy();
}

function authRedirect(string $path): void
{
    header('Location: ' . $path, true, 303);
    exit;
}
