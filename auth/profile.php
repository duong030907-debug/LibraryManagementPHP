<?php
require_once __DIR__ . '/../app/page.php';
$basePath = '../';
$currentUser = requireUser($basePath);
$pageTitle = 'Thông tin tài khoản';
$activePage = 'profile';
$roles = ['ADMIN' => 'Quản trị viên', 'LIBRARIAN' => 'Thủ thư', 'STUDENT' => 'Thành viên'];
require __DIR__ . '/../app/components/page-start.php';
?>
<h1 class="h2 fw-bold mb-4"><?= e($pageTitle) ?></h1>
<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <section class="card shadow-sm p-4">
      <div class="text-center mb-4">
        <i class="bi bi-person-circle display-4 text-primary" aria-hidden="true"></i>
        <h2 class="h4 mt-3"><?= e($currentUser['full_name']) ?></h2>
        <span class="badge text-bg-primary"><?= e($roles[$currentUser['role']] ?? $currentUser['role']) ?></span>
      </div>
      <dl class="row border-top pt-3">
        <dt class="col-sm-5">ID</dt><dd class="col-sm-7">#<?= (int) $currentUser['id'] ?></dd>
        <dt class="col-sm-5">Tên đăng nhập</dt><dd class="col-sm-7"><?= e($currentUser['username']) ?></dd>
        <dt class="col-sm-5">Email</dt><dd class="col-sm-7 text-break"><?= e($currentUser['email'] ?: 'Chưa cập nhật') ?></dd>
        <dt class="col-sm-5">Vai trò</dt><dd class="col-sm-7"><?= e($roles[$currentUser['role']] ?? $currentUser['role']) ?></dd>
        <dt class="col-sm-5">Ngày tham gia</dt><dd class="col-sm-7"><?= displayDate($currentUser['created_at']) ?></dd>
      </dl>
      <div class="d-flex flex-wrap justify-content-center gap-2">
        <a class="btn btn-outline-primary" href="../borrow/history.php?mine=1"><i class="bi bi-clock-history me-1"></i>Lịch sử mượn của tôi</a>
        <?php require __DIR__ . '/../app/components/logout-form.php'; ?>
      </div>
    </section>
  </div>
</div>
<?php require __DIR__ . '/../app/components/page-end.php'; ?>
