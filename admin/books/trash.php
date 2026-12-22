<?php
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/Books.php';
$basePath = '../../';
$activeAdminPage = 'books';
$pageTitle = 'Thùng rác sách';
$currentUser = requireStaff($basePath);
$model = new Books();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireFormToken($basePath, $currentUser);
    $ids = filter_var_array((array) ($_POST['ids'] ?? []), FILTER_VALIDATE_INT);
    $ids = array_unique(array_filter($ids, static fn ($id) => $id > 0));
    sort($ids);
    try {
        if (!$ids) {
            throw new DomainException('Chọn ít nhất một đầu sách.');
        }
        if (authPost('action') === 'restore') {
            $model->restore($ids);
            adminNotice('Đã khôi phục sách đã chọn.', 'trash.php');
        }
        if (authPost('action') === 'purge' && $currentUser['role'] === 'ADMIN') {
            $model->purge($ids);
            adminNotice('Đã xóa vĩnh viễn sách đã chọn.', 'trash.php');
        }
        showError(403, $basePath, $currentUser);
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    }
}
$books = $model->trash();
require __DIR__ . '/../../app/components/admin-start.php';
?>
<a class="btn btn-outline-secondary mb-3" href="index.php">Quay lại kho sách</a>
<form method="post" class="card shadow-sm">
  <input type="hidden" name="csrf_token" value="<?= e(authToken()) ?>">
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead class="table-light"><tr><th>Chọn</th><th>Tên sách</th><th>Tác giả</th><th>ISBN</th></tr></thead>
    <tbody>
    <?php foreach ($books as $book): ?>
      <tr><td><input class="form-check-input" type="checkbox" name="ids[]" value="<?= (int) $book['id'] ?>" aria-label="<?= e($book['title']) ?>"></td>
        <td><?= e($book['title']) ?></td><td><?= e($book['author']) ?></td><td><?= e($book['isbn']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$books): ?><tr><td colspan="4" class="text-center text-body-secondary py-4">Thùng rác trống.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <?php if ($books): ?>
    <div class="card-body d-flex gap-2">
      <button class="btn btn-primary" name="action" value="restore">Khôi phục đã chọn</button>
      <?php if ($currentUser['role'] === 'ADMIN'): ?>
        <button class="btn btn-outline-danger" name="action" value="purge" onclick="return confirm('Xóa vĩnh viễn sách đã chọn?')">Xóa vĩnh viễn</button>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</form>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
