<?php
$pageTitle = 'Kho sách';
$pageDescription = 'Quản lý danh mục sách và số lượng bản sách.';
$basePath = '../../';
$activeAdminPage = 'books';
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/Books.php';
$currentUser = requireStaff($basePath);
$model = new Books();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireFormToken($basePath, $currentUser);
    try {
        $model->remove((int) authPost('id'));
        adminNotice('Đã chuyển sách vào thùng rác.');
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    }
}
$query = queryText('q');
$books = $model->search($query);
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="d-flex justify-content-between align-items-center gap-2 mb-3">
  <h2 class="h5 mb-0">Danh mục hiện có <span class="badge bg-primary-subtle text-primary-emphasis"><?= count($books) ?> đầu sách</span></h2>
  <div><a class="btn btn-outline-secondary" href="trash.php">Thùng rác</a> <a class="btn btn-primary" href="form.php"><i class="bi bi-plus-lg me-1"></i>Thêm sách</a></div>
</div>
<?php $searchPlaceholder = 'Tên sách, tác giả, ISBN hoặc mã nội bộ';
require __DIR__ . '/../../app/components/admin-search.php'; ?>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Tên sách</th>
          <th>Tác giả</th>
          <th>Thể loại</th>
          <th>Tồn kho</th>
          <th class="text-end">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($books as $book): $id = (int) $book['id']; ?>
          <tr>
            <td><strong><?= e($book['title']) ?></strong>
              <div class="small text-body-secondary">ISBN-13: <?= e($book['isbn']) ?></div>
              <div class="small text-body-secondary">Mã nội bộ #<?= $id ?></div>
            </td>
            <td><?= e($book['author']) ?></td>
            <td><?= e(implode(', ', array_column($book['categories'], 'name')) ?: 'Chưa phân loại') ?></td>
            <td class="text-nowrap"><?= (int) $book['available'] ?>/<?= (int) $book['total'] ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa</a>
              <?php $actionFields = ['id' => $id]; $actionLabel = 'Xóa'; $actionStyle = 'danger'; $confirmAction = true;
              require __DIR__ . '/../../app/components/admin-action.php'; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$books): ?><tr><td colspan="5" class="text-center text-body-secondary py-4">Không tìm thấy sách.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
