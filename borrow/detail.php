<?php
require_once __DIR__ . '/../app/page.php';
require_once __DIR__ . '/../app/models/BorrowRecords.php';
$basePath = '../';
$currentUser = requireUser($basePath);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$loan = $id ? (new BorrowRecords())->findVisible($id, (int) $currentUser['id'], authCanManage($currentUser)) : null;
if (!$loan) {
    showError(404, $basePath, $currentUser);
}
$pageTitle = 'Chi tiết phiếu mượn #' . $id;
$activePage = 'history';
$notice = $_SESSION['borrow_notice'] ?? '';
unset($_SESSION['borrow_notice']);
$pickupDate = $loan['status'] === 'PENDING'
    ? (new DateTimeImmutable($loan['borrow_date']))->modify('+1 day')->format('d/m/Y') : null;
require __DIR__ . '/../app/components/page-start.php';
?>
<header class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
  <h1 class="h2 fw-bold mb-0"><?= e($pageTitle) ?></h1>
  <a class="btn btn-outline-secondary" href="history.php"><i class="bi bi-arrow-left me-1"></i>Lịch sử mượn</a>
</header>
<div class="card shadow-sm p-4">
  <?php if ($notice): ?><div class="alert alert-success" role="status"><?= e($notice) ?></div><?php endif; ?>
  <div class="d-flex align-items-start gap-3 mb-4">
    <i class="bi bi-book display-5 text-primary" aria-hidden="true"></i>
    <div>
      <h2 class="h4"><a class="text-decoration-none" href="../book/detail.php?id=<?= (int) $loan['book_id'] ?>"><?= e($loan['title']) ?></a></h2>
      <p class="text-body-secondary mb-2"><?= e($loan['author']) ?></p>
      <?php require __DIR__ . '/../app/components/loan-status.php'; ?>
    </div>
  </div>
  <dl class="row mb-3">
    <dt class="col-sm-4">Người mượn</dt><dd class="col-sm-8"><?= e($loan['full_name']) ?> (<?= e($loan['username']) ?>)</dd>
    <dt class="col-sm-4">Ngày đăng ký / mượn</dt><dd class="col-sm-8"><?= displayDate($loan['borrow_date']) ?></dd>
    <dt class="col-sm-4">Hạn trả</dt><dd class="col-sm-8"><?= displayDate($loan['due_date']) ?></dd>
    <dt class="col-sm-4">Ngày trả</dt><dd class="col-sm-8"><?= displayDate($loan['return_date']) ?></dd>
    <dt class="col-sm-4">Ghi chú</dt><dd class="col-sm-8 text-break"><?= e($loan['notes'] ?: 'Không có') ?></dd>
    <dt class="col-sm-4">Tiền phạt</dt><dd class="col-sm-8"><?= number_format((float) $loan['fine_amount'], 0, ',', '.') ?> đ<?= (float) $loan['fine_amount'] > 0 ? ($loan['fine_paid'] ? ' · Đã thanh toán' : ' · Chưa thanh toán') : '' ?></dd>
  </dl>
  <?php if ($pickupDate): ?>
    <p class="alert alert-info">Lấy sách từ 07:00–11:30 hoặc 13:00–17:00 ngày <?= e($pickupDate) ?>.</p>
  <?php endif; ?>
  <div><?php require __DIR__ . '/../app/components/loan-code.php'; ?></div>
</div>
<?php if ($notice && $pickupDate && $loan['pickup_code']): ?>
  <?php
  $modalMessage = "Mã lấy sách: #{$loan['pickup_code']}. Lấy sách từ 07:00–11:30 hoặc 13:00–17:00 ngày $pickupDate.";
  ?>
  <div class="modal fade" id="borrowSuccess" tabindex="-1" aria-labelledby="borrowSuccessTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h2 id="borrowSuccessTitle" class="modal-title fs-5"><?= e($notice) ?></h2>
          <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>
        <div class="modal-body"><?= e($modalMessage) ?></div>
        <div class="modal-footer">
          <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Đã hiểu</button>
        </div>
      </div>
    </div>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.bootstrap) {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('borrowSuccess')).show();
      }
    });
  </script>
<?php endif; ?>
<?php require __DIR__ . '/../app/components/page-end.php'; ?>
