<?php
$pageTitle = 'Quản lý phản hồi';
$pageDescription = 'Xem và xử lý phản hồi ẩn danh của bạn đọc.';
$basePath = '../../';
$activeAdminPage = 'feedback';
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/Feedback.php';
$currentUser = requireStaff($basePath);
$model = new Feedback();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireFormToken($basePath, $currentUser);
    try {
        $model->handle((int) authPost('id'), $currentUser['full_name']);
        adminNotice('Đã đánh dấu phản hồi là đã xử lý.');
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    }
}
$feedback = $model->all();
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="card shadow-sm">
  <div class="card-body">
    <h2 class="h5 fw-bold">Tất cả phản hồi</h2>
    <p class="small text-body-secondary mb-0"><i class="bi bi-shield-lock me-1"></i>Phản hồi ẩn danh · <?= count($feedback) ?> phản hồi</p>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Mã</th>
          <th>Tiêu đề và nội dung</th>
          <th>Ngày gửi</th>
          <th>Trạng thái</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($feedback as $row): ?>
          <tr>
            <td>#<?= (int) $row['id'] ?></td>
            <td><strong><?= e($row['title']) ?></strong><p class="text-body-secondary small text-break mb-0"><?= e($row['content']) ?></p></td>
            <td class="text-nowrap"><?= displayDate($row['created_at']) ?></td>
            <?php if ($row['handled_by'] !== null): ?>
              <td><span class="badge text-bg-success">Đã xử lý</span><div class="small"><?= e($row['handled_by']) ?></div></td><td>—</td>
            <?php else: ?>
              <td><span class="badge text-bg-warning">Chưa xử lý</span></td>
              <td><?php $actionFields = ['id' => $row['id']]; $actionLabel = 'Xử lý';
              require __DIR__ . '/../../app/components/admin-action.php'; ?></td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
        <?php if (!$feedback): ?><tr><td colspan="5" class="text-center text-body-secondary py-4">Chưa có phản hồi.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
