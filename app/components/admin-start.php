<?php
require_once __DIR__ . '/../auth.php';

$currentUser = authCurrentUser();
if ($currentUser === null) {
    authRedirect($basePath . 'auth/login.php');
}
if (!authCanManage($currentUser)) {
    http_response_code(403);
    $pageTitle = 'Không có quyền truy cập — Thư Viện Sách';
    $bootstrapOnly = true;
    require __DIR__ . '/access-denied.php';
    exit;
}
?>
<!doctype html>
<html lang="vi">
<?php require __DIR__ . '/head.php'; ?>

<body class="bg-body-tertiary min-vh-100 d-flex flex-column">
  <header class="bg-white border-bottom">
    <nav class="navbar container-fluid px-3 px-lg-4 py-3" aria-label="Điều hướng chính">
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-primary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMenu" aria-controls="adminMenu" aria-label="Mở menu quản trị"><i class="bi bi-list"></i></button>
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary-emphasis" href="<?= $basePath ?>admin/index.php">
          <span class="bg-primary text-white rounded-3 p-2"><i class="bi bi-book-half" aria-hidden="true"></i></span>
          Thư Viện Sách
        </a>
      </div>
      <div class="d-flex align-items-center gap-3">
        <a class="btn btn-sm btn-outline-primary" href="<?= $basePath ?>index.php"><i class="bi bi-house-door me-1"></i>Trang sách</a>
        <span class="text-body-secondary small d-none d-md-inline"><i class="bi bi-person-circle me-1" aria-hidden="true"></i><?= htmlspecialchars($currentUser['full_name'], ENT_QUOTES, 'UTF-8') ?></span>
        <?php require __DIR__ . '/logout-form.php'; ?>
      </div>
    </nav>
  </header>
  <div class="container-fluid flex-grow-1 px-3 px-lg-4 py-4">
    <div class="row g-4">
      <aside class="col-lg-3 col-xl-2">
        <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="adminMenu" aria-labelledby="adminMenuTitle">
          <div class="offcanvas-header">
            <h2 class="offcanvas-title h5" id="adminMenuTitle">Quản trị</h2><button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminMenu" aria-label="Đóng"></button>
          </div>
          <div class="offcanvas-body p-0 d-block">
            <div class="card shadow-sm p-3">
              <h2 class="h6 text-body-secondary px-3 mb-3">Quản trị thư viện</h2>
              <?php require __DIR__ . '/admin-sidebar.php'; ?>
            </div>
          </div>
        </div>
      </aside>
      <main class="col-12 col-lg-9 col-xl-10">
        <?php $breadcrumbTitle = $pageTitle;
        require __DIR__ . '/breadcrumb.php'; ?>
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
          <div>
            <h1 class="h2 fw-bold mb-1"><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
            <?php if (!empty($pageDescription)): ?><p class="text-body-secondary mb-0"><?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
          </div>
          <span class="badge bg-primary-subtle text-primary-emphasis"><i class="bi bi-shield-check me-1"></i><?= htmlspecialchars($currentUser['role'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <div class="alert alert-light border small py-2" role="note"><i class="bi bi-info-circle me-1"></i>Dữ liệu minh họa. Chưa kết nối cơ sở dữ liệu; các thao tác lưu, tìm kiếm và xác nhận chưa xử lý nghiệp vụ.</div>