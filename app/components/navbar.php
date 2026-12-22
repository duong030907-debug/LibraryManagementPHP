<?php $navBase = htmlspecialchars($basePath ?? '', ENT_QUOTES, 'UTF-8'); ?>
<header class="bg-white border-bottom">
  <nav class="navbar navbar-expand-md container py-3" aria-label="Điều hướng chính">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary-emphasis" href="<?= $navBase ?>index.php">
      <span class="bg-primary text-white rounded-3 p-2"><i class="bi bi-book-half fs-5" aria-hidden="true"></i></span>
      Thư Viện Sách
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Mở menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav gap-md-2 me-auto mb-3 mb-md-0">
        <li class="nav-item"><a class="nav-link<?= ($activePage ?? '') === 'books' ? ' active' : '' ?>"<?= ($activePage ?? '') === 'books' ? ' aria-current="page"' : '' ?> href="<?= $navBase ?>index.php"><i class="bi bi-journals me-2" aria-hidden="true"></i>Sách</a></li>
        <li class="nav-item"><a class="nav-link<?= ($activePage ?? '') === 'documents' ? ' active' : '' ?>"<?= ($activePage ?? '') === 'documents' ? ' aria-current="page"' : '' ?> href="<?= $navBase ?>documents/index.php"><i class="bi bi-file-earmark-text me-2" aria-hidden="true"></i>Tài liệu số</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $navBase ?>admin/index.php"><i class="bi bi-shield-check me-2" aria-hidden="true"></i>Quản trị</a></li>
      </ul>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-primary" href="<?= $navBase ?>auth/login.php">Đăng nhập</a>
        <a class="btn btn-primary" href="<?= $navBase ?>auth/register.php">Đăng ký</a>
      </div>
    </div>
  </nav>
</header>
