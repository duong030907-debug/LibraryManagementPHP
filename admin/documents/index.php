<?php
$pageTitle = 'Tài liệu số';
$pageDescription = 'Quản lý các tệp và tài liệu đã đăng.';
$basePath = '../../';
$activeAdminPage = 'documents';
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/Documents.php';
$currentUser = requireStaff($basePath);
$model = new Documents();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireFormToken($basePath, $currentUser);
    if (!$model->delete((int) authPost('id'))) {
        showError(404, $basePath, $currentUser);
    }
    adminNotice('Đã chuyển tài liệu vào thùng rác.');
}
$query = queryText('q');
$documents = $model->search($query, '');
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <h2 class="h5 mb-0">Tài liệu đã đăng</h2>
  <div><a class="btn btn-outline-secondary" href="trash.php">Thùng rác</a> <a class="btn btn-primary" href="form.php"><i class="bi bi-cloud-upload me-1"></i>Upload tài liệu</a></div>
</div>
<?php $searchPlaceholder = 'Tiêu đề, tác giả, tên tệp hoặc mã tài liệu';
require __DIR__ . '/../../app/components/admin-search.php'; ?>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Tài liệu</th>
          <th>Loại</th>
          <th>Lượt tải</th>
          <th class="text-end">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($documents as $document): $id = (int) $document['id']; ?>
          <tr>
            <td>
              <div class="d-flex gap-3 align-items-center"><i class="bi bi-file-earmark-text text-primary fs-3"></i>
                <div><strong><?= e($document['title']) ?></strong>
                  <div class="small text-body-secondary"><?= e($document['author']) ?> · #<?= $id ?></div>
                  <div class="small text-body-secondary"><?= e($document['file_name']) ?></div>
                </div>
              </div>
            </td>
            <td><?= e(Documents::TYPES[$document['document_type']] ?? $document['document_type']) ?></td>
            <td><?= (int) $document['download_count'] ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa</a>
              <a class="btn btn-sm btn-outline-secondary" href="../../documents/download.php?id=<?= $id ?>&amp;download=1">Tải xuống</a>
              <?php $actionFields = ['id' => $id]; $actionStyle = 'danger'; $actionLabel = 'Xóa'; $confirmAction = true;
              require __DIR__ . '/../../app/components/admin-action.php'; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$documents): ?><tr><td colspan="4" class="text-center text-body-secondary py-4">Không tìm thấy tài liệu.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
