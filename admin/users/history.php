<?php
$basePath = '../../';
$activeAdminPage = 'users';
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/BorrowRecords.php';
$currentUser = requireStaff($basePath);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$user = $id ? (new Users())->find($id) : null;
if (!$user) {
    showError(404, $basePath, $currentUser);
}
$loans = (new BorrowRecords())->search($id, false, 'history', '');
$from = $_GET['from'] ?? '';
$back = $from === 'overdue' ? '../borrowing/index.php?overdue=1' : ($from === 'borrowing' ? '../borrowing/index.php' : 'index.php');
$pageTitle = 'Thông tin người dùng';
require __DIR__ . '/../../app/components/admin-start.php';
?>
<a class="btn btn-outline-secondary mb-3" href="<?= $back ?>"><i class="bi bi-arrow-left me-1"></i>Quay lại</a>
<section class="card shadow-sm mb-3"><div class="card-body p-4">
  <h2 class="h5 fw-bold mb-3"><i class="bi bi-person-vcard me-2"></i>Thông tin tài khoản</h2>
  <div class="row g-3">
    <div class="col-md-4"><div class="rounded-3 bg-primary-subtle text-primary p-3 d-inline-flex fs-3 mb-2"><i class="bi bi-person"></i></div><div class="fw-bold"><?= e($user['full_name']) ?></div><div class="text-body-secondary small">#<?= $id ?> · @<?= e($user['username']) ?></div></div>
    <div class="col-md-8"><dl class="row mb-0"><dt class="col-sm-4">Email</dt><dd class="col-sm-8"><?= e($user['email']) ?></dd><dt class="col-sm-4">Vai trò</dt><dd class="col-sm-8"><?= e(Users::ROLES[$user['role']] ?? $user['role']) ?></dd><dt class="col-sm-4">Trạng thái</dt><dd class="col-sm-8"><span class="badge text-bg-<?= $user['active'] ? 'success' : 'secondary' ?>"><?= $user['active'] ? 'Hoạt động' : 'Đã khóa' ?></span></dd></dl>
      <?php if ($currentUser['role'] === 'ADMIN'): ?><a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa tài khoản</a><?php endif; ?>
    </div>
  </div>
</div></section>
<section class="card shadow-sm"><div class="card-body pb-0"><h2 class="h5 fw-bold">Lịch sử mượn trả</h2></div><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>#</th><th>Tên sách</th><th>Ngày mượn</th><th>Hạn trả</th><th>Ngày trả</th><th>Trạng thái</th><th>Tiền phạt</th><th>Chi tiết</th></tr></thead><tbody>
<?php foreach ($loans as $loan): $recordId = (int) $loan['id']; ?>
  <tr><td><?= $recordId ?></td><td><?= e($loan['title']) ?></td><td><?= displayDate($loan['borrow_date']) ?></td><td><?= displayDate($loan['due_date']) ?></td><td><?= displayDate($loan['return_date']) ?></td><td><?php require __DIR__ . '/../../app/components/loan-status.php'; ?></td><td class="text-nowrap"><?= number_format((float) $loan['fine_amount'], 0, ',', '.') ?> ₫</td><td><a class="btn btn-sm btn-outline-primary" href="../borrowing/detail.php?id=<?= $recordId ?>">Xem</a></td></tr>
<?php endforeach; if (!$loans): ?><tr><td colspan="8" class="text-center text-body-secondary py-4">Người dùng này chưa có lịch sử mượn.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
