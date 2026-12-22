<?php
$pageTitle = 'Người dùng';
$pageDescription = 'Quản lý tài khoản, vai trò và trạng thái hoạt động.';
$basePath = '../../';
$activeAdminPage = 'users';
require_once __DIR__ . '/../../app/admin.php';
$posting = $_SERVER['REQUEST_METHOD'] === 'POST';
$currentUser = requireStaff($basePath, $posting);
$isAdmin = $currentUser['role'] === 'ADMIN';
$model = new Users();
if ($posting) {
    requireFormToken($basePath, $currentUser);
    try {
        $id = (int) authPost('id');
        if (!$model->find($id)) {
            showError(404, $basePath, $currentUser);
        }
        $model->change($id, authPost('action'), (int) $currentUser['id']);
        adminNotice('Đã cập nhật tài khoản.');
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    }
}
$query = queryText('q');
$users = $model->search($query);
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><h2 class="h5 mb-0">Quản lý người dùng</h2>
  <?php if ($isAdmin): ?><a class="btn btn-primary" href="form.php"><i class="bi bi-person-plus me-1"></i>Tạo tài khoản</a><?php endif; ?>
</div>
<?php $searchPlaceholder = 'Họ tên, tên đăng nhập, email hoặc mã tài khoản'; require __DIR__ . '/../../app/components/admin-search.php'; ?>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead class="table-light"><tr><th>Người dùng</th><th>Email</th><th>Vai trò</th><th>Trạng thái</th><th class="text-end">Hành động</th></tr></thead>
  <tbody>
  <?php foreach ($users as $user): $id = (int) $user['id']; ?>
    <tr>
      <td><strong><?= e($user['full_name']) ?></strong><div class="small text-body-secondary">@<?= e($user['username']) ?> · #<?= $id ?></div></td><td><?= e($user['email']) ?></td><td><span class="badge bg-primary-subtle text-primary-emphasis"><?= e(Users::ROLES[$user['role']] ?? $user['role']) ?></span></td><td><span class="badge text-bg-<?= $user['active'] ? 'success' : 'secondary' ?>"><?= $user['active'] ? 'Hoạt động' : 'Đã khóa' ?></span></td>
      <td><div class="d-flex flex-wrap gap-1 justify-content-end">
        <a class="btn btn-sm btn-outline-primary" href="history.php?id=<?= $id ?>">Thông tin</a>
        <?php if ($isAdmin): ?><a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa</a><?php endif; ?>
        <?php if ($isAdmin && $id !== (int) $currentUser['id']): ?>
          <?php if (in_array($user['role'], ['STUDENT', 'LIBRARIAN'], true)):
            $actionFields = ['id' => $id, 'action' => $user['role'] === 'STUDENT' ? 'promote' : 'demote'];
            $actionLabel = $user['role'] === 'STUDENT' ? 'Thăng cấp thủ thư' : 'Hạ cấp thành viên';
            $actionStyle = 'secondary'; $confirmAction = true;
            require __DIR__ . '/../../app/components/admin-action.php';
          endif;
          $actionFields = ['id' => $id, 'action' => $user['active'] ? 'lock' : 'unlock'];
          $actionLabel = $user['active'] ? 'Khóa' : 'Kích hoạt lại';
          $actionStyle = $user['active'] ? 'danger' : 'success'; $confirmAction = true;
          require __DIR__ . '/../../app/components/admin-action.php'; ?>
        <?php endif; ?>
      </div></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$users): ?><tr><td colspan="5" class="text-center text-body-secondary py-4">Không tìm thấy người dùng.</td></tr><?php endif; ?>
  </tbody>
</table></div></div>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
