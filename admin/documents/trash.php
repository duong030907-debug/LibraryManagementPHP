<?php
$pageTitle = 'Thùng rác tài liệu số';
$pageDescription = 'Xem và khôi phục tài liệu đã xóa.';
$basePath = '../../';
$activeAdminPage = 'documents';
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/Documents.php';
$currentUser = requireStaff($basePath);
$model = new Documents();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireFormToken($basePath, $currentUser);
    if (!$model->restore((int) authPost('id'))) {
        showError(404, $basePath, $currentUser);
    }
    adminNotice('Đã khôi phục tài liệu.', 'trash.php');
}
$documents = $model->trash();
require __DIR__ . '/../../app/components/admin-start.php';
?>
<a class="btn btn-outline-secondary mb-3" href="index.php">Quay lại tài liệu số</a>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Tài liệu</th>
          <th>Thời điểm xóa</th>
          <th class="text-end">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($documents as $document): ?>
          <tr>
            <td>
              <strong><?= e($document['title']) ?></strong>
              <div class="small text-body-secondary"><?= e($document['author']) ?> · #<?= (int) $document['id'] ?></div>
              <div class="small text-body-secondary"><?= e($document['file_name']) ?></div>
            </td>
            <td><?= e($document['deleted_at']) ?></td>
            <td class="text-end text-nowrap">
              <?php $actionFields = ['id' => (int) $document['id']]; $actionLabel = 'Khôi phục';
              require __DIR__ . '/../../app/components/admin-action.php'; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$documents): ?><tr><td colspan="3" class="text-center text-body-secondary py-4">Thùng rác trống.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
