<?php
$basePath = '../../';
$activeAdminPage = 'users';
require __DIR__ . '/../../app/components/admin-demo-data.php';
$id = (int) ($_GET['id'] ?? 1);
$user = $demoUsers[$id] ?? null;
$from = $_GET['from'] ?? '';
$back = $from === 'overdue' ? '../borrowing/index.php?overdue=1' : ($from === 'borrowing' ? '../borrowing/index.php' : 'index.php');
$pageTitle = 'Thông tin người dùng';
require __DIR__ . '/../../app/components/admin-start.php';
?>
<a class="btn btn-outline-secondary mb-3" href="<?= $back ?>"><i class="bi bi-arrow-left me-1"></i>Quay lại</a>
<?php if ($user): ?>
<section class="card shadow-sm mb-3"><div class="card-body p-4">
  <h2 class="h5 fw-bold mb-3"><i class="bi bi-person-vcard me-2"></i>Thông tin tài khoản</h2>
  <div class="row g-3">
    <div class="col-md-4"><div class="rounded-3 bg-primary-subtle text-primary p-3 d-inline-flex fs-3 mb-2"><i class="bi bi-person"></i></div><div class="fw-bold"><?= $user['fullName'] ?></div><div class="text-body-secondary small">#<?= $id ?> · @<?= $user['username'] ?></div></div>
    <div class="col-md-8"><dl class="row mb-0"><dt class="col-sm-4">Email</dt><dd class="col-sm-8"><?= $user['email'] ?></dd><dt class="col-sm-4">Vai trò</dt><dd class="col-sm-8"><?= $demoRoles[$user['role']] ?></dd><dt class="col-sm-4">Trạng thái</dt><dd class="col-sm-8"><span class="badge text-bg-<?= $user['active'] ? 'success' : 'secondary' ?>"><?= $user['active'] ? 'Hoạt động' : 'Đã khóa' ?></span></dd></dl><a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa tài khoản</a></div>
  </div>
</div></section>
<section class="card shadow-sm"><div class="card-body pb-0"><h2 class="h5 fw-bold">Lịch sử mượn trả</h2></div><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>#</th><th>Tên sách</th><th>Ngày mượn</th><th>Hạn trả</th><th>Ngày trả</th><th>Trạng thái</th><th>Tiền phạt</th><th>Chi tiết</th></tr></thead><tbody>
<?php $hasRecords = false; foreach ($demoBorrows as $recordId => $record): if ($record['user'] !== $id) continue; $hasRecords = true; ?>
  <tr><td><?= $recordId ?></td><td><?= $demoBooks[$record['book']]['title'] ?></td><td><?= $record['borrowDate'] ?></td><td><?= $record['dueDate'] ?></td><td><?= $record['returnDate'] ?></td><td><?php $status = $record['status']; require __DIR__ . '/../../app/components/admin-status.php'; ?></td><td class="text-nowrap"><?= number_format($record['fine'], 0, ',', '.') ?> ₫</td><td><a class="btn btn-sm btn-outline-primary" href="../borrowing/detail.php?id=<?= $recordId ?>">Xem</a></td></tr>
<?php endforeach; if (!$hasRecords): ?><tr><td colspan="8" class="text-center text-body-secondary py-4">Người dùng này chưa có lịch sử mượn.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php else: ?><div class="alert alert-warning">Không tìm thấy tài khoản mẫu.</div><?php endif; ?>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
