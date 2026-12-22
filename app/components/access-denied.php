<!doctype html>
<html lang="vi">
<?php require __DIR__ . '/head.php'; ?>
<body class="bg-body-tertiary min-vh-100 d-flex flex-column">
  <main class="container flex-grow-1 d-flex justify-content-center align-items-center py-5">
    <section class="card shadow-sm p-4 text-center">
      <i class="bi bi-shield-lock fs-1 text-primary" aria-hidden="true"></i>
      <h1 class="h4 mt-3">Không có quyền truy cập</h1>
      <p class="text-body-secondary">Chỉ thủ thư và quản trị viên được truy cập trang này.</p>
      <div><a class="btn btn-primary" href="<?= htmlspecialchars($basePath . 'index.php', ENT_QUOTES, 'UTF-8') ?>">Quay về trang chủ</a></div>
    </section>
  </main>
  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
