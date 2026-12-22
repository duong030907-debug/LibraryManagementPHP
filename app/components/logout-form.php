<form action="<?= htmlspecialchars(($basePath ?? '') . 'auth/logout.php', ENT_QUOTES, 'UTF-8') ?>" method="post" class="m-0">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(authToken(), ENT_QUOTES, 'UTF-8') ?>">
  <button class="btn btn-outline-primary btn-sm" type="submit"><i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Đăng xuất</button>
</form>
