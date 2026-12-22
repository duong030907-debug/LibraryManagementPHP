<?php

class Session
{
    private const USER_ID_KEY = 'user_id';

    // Call before sending output, while PHP can still set session cookies.
    public function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $https = $_SERVER['HTTPS'] ?? '';

        if (!session_start([
            'use_strict_mode' => 1,
            'use_only_cookies' => 1,
            'use_cookies' => 1,
            'use_trans_sid' => 0,
            'cookie_lifetime' => 0,
            'cookie_httponly' => 1,
            'cookie_secure' => $https !== '' && strtolower($https) !== 'off',
            'cookie_samesite' => 'Lax',
        ])) {
            throw new RuntimeException('Could not start the session.');
        }
    }

    // The caller must verify the user's credentials first.
    public function login(int $userId): void
    {
        if ($userId < 1) {
            throw new InvalidArgumentException('User ID must be positive.');
        }

        $this->start();

        if (!session_regenerate_id(true)) {
            throw new RuntimeException('Could not regenerate the session ID.');
        }

        $_SESSION[self::USER_ID_KEY] = $userId;
    }

    public function userId(): ?int
    {
        $this->start();

        $userId = $_SESSION[self::USER_ID_KEY] ?? null;

        return is_int($userId) && $userId > 0 ? $userId : null;
    }

    public function isLoggedIn(): bool
    {
        return $this->userId() !== null;
    }

    public function logout(): void
    {
        $this->start();

        $_SESSION = [];
        $cookie = session_get_cookie_params();

        if (!session_destroy()) {
            throw new RuntimeException('Could not destroy the session.');
        }

        $cookie['expires'] = time() - 3600;
        unset($cookie['lifetime']);

        if (!setcookie(session_name(), '', $cookie)) {
            throw new RuntimeException('Could not expire the session cookie.');
        }

        unset($_COOKIE[session_name()]);
    }
}
