<?php

require_once __DIR__ . '/auth.php';

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function queryText(string $key): string
{
    return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
}

function requireUser(string $basePath): array
{
    $user = authCurrentUser();
    if ($user === null) {
        authRedirect($basePath . 'auth/login.php');
    }
    header('Cache-Control: no-store');
    return $user;
}

function requireFormToken(string $basePath, array $user): void
{
    if (!authValidToken()) {
        showError(403, $basePath, $user);
    }
}

function displayDate(?string $date): string
{
    return $date ? (new DateTimeImmutable($date))->format('d/m/Y') : '—';
}

function bookCoverUrl(array $book, string $basePath): string
{
    if ($book['has_cover']) {
        return $basePath . 'book/cover.php?id=' . (int) $book['id'];
    }
    $url = $book['image_path'] ?? '';
    if (filter_var($url, FILTER_VALIDATE_URL) && in_array(parse_url($url, PHP_URL_SCHEME), ['https', 'http'], true)) {
        return $url;
    }
    return preg_match('~^public/images/[\w.-]+\.(?:jpe?g|png|webp|gif)$~iD', $url) ? $basePath . $url : '';
}

function showError(int $status, string $basePath, ?array $currentUser = null): void
{
    http_response_code($status);
    $pageTitle = 'Lỗi ' . $status;
    $message = [
        403 => 'Bạn không có quyền truy cập trang này.',
        404 => 'Không tìm thấy nội dung bạn yêu cầu.',
        500 => 'Đã xảy ra lỗi. Vui lòng thử lại sau.',
    ][$status] ?? 'Không thể xử lý yêu cầu.';
    require __DIR__ . '/components/page-start.php';
    ?>
    <div class="card shadow-sm text-center p-5 my-4 mx-auto">
      <i class="bi bi-exclamation-triangle text-danger display-5" aria-hidden="true"></i>
      <h1 class="h2 mt-3"><?= e($pageTitle) ?></h1>
      <p class="text-body-secondary"><?= e($message) ?></p>
      <div><a class="btn btn-primary" href="<?= e($basePath) ?>index.php"><i class="bi bi-house-door me-1"></i>Về trang chủ</a></div>
    </div>
    <?php
    require __DIR__ . '/components/page-end.php';
    exit;
}
