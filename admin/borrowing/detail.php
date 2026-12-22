<?php
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/BorrowRecords.php';
$basePath = '../../';
$activeAdminPage = 'borrowing';
$currentUser = requireStaff($basePath);
$model = new BorrowRecords();
$posting = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($posting) {
    requireFormToken($basePath, $currentUser);
}
$id = filter_input($posting ? INPUT_POST : INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$loan = $id ? $model->findVisible($id, (int) $currentUser['id'], true) : null;
if (!$loan) {
    showError(404, $basePath, $currentUser);
}
if ($posting) {
    $action = authPost('action');
    try {
        if (!in_array($action, ['pickup', 'return', 'pay', 'delete'], true)) {
            throw new DomainException('Thao tác không hợp lệ.');
        }
        $model->change($id, $action, authPost('code'));
        adminNotice('Đã cập nhật phiếu mượn.', $action === 'delete' ? 'index.php?view=history' : 'detail.php?id=' . $id);
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    }
}
$pageTitle = 'Chi tiết phiếu mượn #' . $id;
require __DIR__ . '/../../app/components/admin-start.php';
?>
<a class="btn btn-outline-secondary mb-3" href="index.php?view=history">Quay lại danh sách</a>
<section class="card shadow-sm p-4">
  <h2 class="h5"><a href="../../book/detail.php?id=<?= (int) $loan['book_id'] ?>"><?= e($loan['title']) ?></a></h2>
  <p><?php require __DIR__ . '/../../app/components/loan-status.php'; ?></p>
  <dl class="row">
    <dt class="col-sm-4">Người mượn</dt><dd class="col-sm-8"><a href="../users/history.php?id=<?= (int) $loan['user_id'] ?>&amp;from=borrowing"><?= e($loan['full_name']) ?></a></dd>
    <dt class="col-sm-4">Ngày đăng ký / mượn</dt><dd class="col-sm-8"><?= displayDate($loan['borrow_date']) ?></dd>
    <dt class="col-sm-4">Hạn trả</dt><dd class="col-sm-8"><?= displayDate($loan['due_date']) ?></dd>
    <dt class="col-sm-4">Ngày trả</dt><dd class="col-sm-8"><?= displayDate($loan['return_date']) ?></dd>
    <dt class="col-sm-4">Ghi chú</dt><dd class="col-sm-8 text-break"><?= e($loan['notes'] ?: 'Không có') ?></dd>
    <dt class="col-sm-4">Tiền phạt</dt><dd class="col-sm-8"><?= number_format((float) $loan['fine_amount'], 0, ',', '.') ?> ₫<?= $loan['fine_paid'] ? ' · Đã thu' : '' ?></dd>
  </dl>
  <div class="d-flex flex-wrap gap-2">
    <?php if ($loan['status'] === 'ACTIVE'): ?><a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa phiếu</a><?php endif; ?>
    <?php if (in_array($loan['status'], ['PENDING', 'ACTIVE'], true)): ?>
      <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#loanCodeModal" data-loan-id="<?= $id ?>" data-loan-action="<?= $loan['status'] === 'PENDING' ? 'pickup' : 'return' ?>"><?= $loan['status'] === 'PENDING' ? 'Giao sách' : 'Nhận trả' ?></button>
    <?php endif; ?>
    <?php if ($loan['status'] === 'RETURNED_LATE' && !$loan['fine_paid'] && $loan['fine_amount'] > 0): ?>
      <?php $actionFields = ['id' => $id, 'action' => 'pay']; $actionLabel = 'Thu phạt';
      require __DIR__ . '/../../app/components/admin-action.php'; ?>
    <?php endif; ?>
    <?php $actionFields = ['id' => $id, 'action' => 'delete']; $actionLabel = 'Xóa phiếu'; $confirmAction = true; $actionStyle = 'danger';
    require __DIR__ . '/../../app/components/admin-action.php'; ?>
  </div>
</section>
<?php require __DIR__ . '/../../app/components/admin-code-modal.php'; ?>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
