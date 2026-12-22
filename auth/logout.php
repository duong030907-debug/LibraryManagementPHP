<?php

require_once __DIR__ . '/../app/auth.php';

authStart();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}
if (!authValidToken()) {
    http_response_code(403);
    exit;
}

authLogout();
authRedirect('login.php');
