<?php
$pageTitle = 'Người dùng';
$pageDescription = 'Quản lý tài khoản, vai trò và trạng thái hoạt động.';
$basePath = '../../';
$activeAdminPage = 'users';
require __DIR__ . '/../../app/components/admin-demo-data.php';
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><h2 class="h5 mb-0">Quản lý người dùng</h2><a class="btn btn-primary" href="form.php"><i class="bi bi-person-plus me-1"></i>Tạo tài khoản</a></div>
<?php $searchPlaceholder = 'Họ tên, tên đăng nhập, email hoặc mã tài khoản'; require __DIR__ . '/../../app/components/admin-search.php'; ?>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead class="table-light"><tr><th>Người dùng</th><th>Email</th><th>Vai trò</th><th>Trạng thái</th><th class="text-end">Hành động</th></tr></thead>
  <tbody>
  <?php foreach ($demoUsers as $id => $user): ?>
    <tr>
      <td><strong><?= $user['fullName'] ?></strong><div class="small text-body-secondary">@<?= $user['username'] ?> · #<?= $id ?></div></td><td><?= $user['email'] ?></td><td><span class="badge bg-primary-subtle text-primary-emphasis"><?= $demoRoles[$user['role']] ?></span></td><td><span class="badge text-bg-<?= $user['active'] ? 'success' : 'secondary' ?>"><?= $user['active'] ? 'Hoạt động' : 'Đã khóa' ?></span></td>
      <td><div class="d-flex flex-wrap gap-1 justify-content-end">
        <a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa</a><a class="btn btn-sm btn-outline-primary" href="history.php?id=<?= $id ?>">Thông tin</a>
        <button class="btn btn-sm btn-outline-secondary" type="button" title="<?= $user['role'] === 'STUDENT' ? 'Thăng cấp thủ thư' : 'Hạ cấp thành viên' ?>" aria-label="<?= $user['role'] === 'STUDENT' ? 'Thăng cấp thủ thư' : 'Hạ cấp thành viên' ?>" data-bs-toggle="modal" data-bs-target="#adminDemoModal"><i class="bi bi-arrow-<?= $user['role'] === 'STUDENT' ? 'up' : 'down' ?>-circle"></i></button>
        <button class="btn btn-sm btn-outline-<?= $user['active'] ? 'danger' : 'success' ?>" type="button" title="<?= $user['active'] ? 'Khóa tài khoản' : 'Kích hoạt lại' ?>" aria-label="<?= $user['active'] ? 'Khóa tài khoản' : 'Kích hoạt lại' ?>" data-bs-toggle="modal" data-bs-target="#adminDemoModal"><i class="bi bi-<?= $user['active'] ? 'lock' : 'unlock' ?>"></i></button>
      </div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
