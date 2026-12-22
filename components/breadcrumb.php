<nav aria-label="breadcrumb" class="my-4">
  <ol class="breadcrumb small mb-0">
    <li class="breadcrumb-item"><a class="text-body-secondary" href="<?= htmlspecialchars(($basePath ?? '') . 'index.php', ENT_QUOTES, 'UTF-8') ?>" aria-label="Trang chủ"><i class="bi bi-house-door"></i></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($breadcrumbTitle, ENT_QUOTES, 'UTF-8') ?></li>
  </ol>
</nav>
