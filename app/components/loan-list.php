<?php
require_once __DIR__ . '/../page.php';
require_once __DIR__ . '/../models/BorrowRecords.php';
$basePath = '../';
$currentUser = requireUser($basePath);
$canManage = authCanManage($currentUser);
if ($mode === 'overdue' && !$canManage) {
    showError(403, $basePath, $currentUser);
}
$mine = $mode === 'history' && queryText('mine') === '1';
$allUsers = $canManage && !$mine;
$query = queryText('q');
$pageTitle = ['active' => 'Sách đang mượn', 'history' => 'Lịch sử mượn sách', 'overdue' => 'Sách quá hạn'][$mode];
$activePage = $mode;
$loans = (new BorrowRecords())->search((int) $currentUser['id'], $allUsers, $mode, $query);
require __DIR__ . '/page-start.php';
?>
<header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h1 class="h2 fw-bold"><?= e($pageTitle) ?></h1>
    <p class="text-body-secondary mb-0"><?= $allUsers ? 'Phiếu mượn của tất cả thành viên.' : 'Phiếu mượn của bạn.' ?></p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a class="btn btn-outline-primary" href="<?= $mode === 'history' ? 'active.php' : 'history.php' ?>"><?= $mode === 'history' ? 'Đang mượn' : 'Xem lịch sử' ?></a>
    <?php if ($canManage && $mode !== 'overdue'): ?>
      <a class="btn btn-outline-danger" href="overdue.php">Quá hạn</a>
    <?php endif; ?>
  </div>
</header>
<?php if ($mode === 'active'): ?>
  <div class="alert alert-info"><i class="bi bi-info-circle me-1"></i>Thời hạn mượn tiêu chuẩn là 14 ngày.</div>
<?php endif; ?>
<form method="get" class="card shadow-sm p-3 mb-4">
  <?php if ($mine): ?><input type="hidden" name="mine" value="1"><?php endif; ?>
  <div class="input-group">
    <label class="visually-hidden" for="loan-search">Tìm phiếu mượn</label>
    <input id="loan-search" type="search" name="q" class="form-control" placeholder="Tên sách, người mượn, mã phiếu hoặc mã của bạn" value="<?= e($query) ?>">
    <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i>Tìm kiếm</button>
    <?php if ($query !== ''): ?><a class="btn btn-outline-secondary" href="<?= e($mode) ?>.php<?= $mine ? '?mine=1' : '' ?>">Xóa</a><?php endif; ?>
  </div>
</form>
<p class="text-body-secondary small">Tìm thấy <?= count($loans) ?> phiếu mượn</p>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light"><tr><th scope="col">Mã phiếu</th><th scope="col">Sách</th>
        <?php if ($allUsers): ?><th scope="col">Người mượn</th><?php endif; ?>
        <th scope="col">Ngày mượn</th><th scope="col">Hạn trả</th>
        <?php if ($mode === 'history'): ?><th scope="col">Ngày trả</th><?php endif; ?>
        <th scope="col">Trạng thái</th><th scope="col">Chi tiết</th></tr></thead>
      <tbody>
        <?php foreach ($loans as $loan): ?>
          <tr>
            <td>#<?= (int) $loan['id'] ?></td>
            <td><a class="fw-semibold text-decoration-none" href="../book/detail.php?id=<?= (int) $loan['book_id'] ?>"><?= e($loan['title']) ?></a><div class="small text-body-secondary"><?= e($loan['author']) ?></div></td>
            <?php if ($allUsers): ?><td><?= e($loan['full_name']) ?><div class="small text-body-secondary"><?= e($loan['username']) ?></div></td><?php endif; ?>
            <td><?= displayDate($loan['borrow_date']) ?></td><td><?= displayDate($loan['due_date']) ?></td>
            <?php if ($mode === 'history'): ?><td><?= displayDate($loan['return_date']) ?></td><?php endif; ?>
            <td><?php require __DIR__ . '/loan-status.php'; ?><div class="mt-1"><?php require __DIR__ . '/loan-code.php'; ?></div></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $loan['id'] ?>">Xem</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if (!$loans): ?>
    <div class="text-center p-5"><i class="bi bi-journal-check display-5 text-secondary"></i><h2 class="h5 mt-3">Không có phiếu mượn phù hợp</h2><a class="btn btn-outline-primary mt-2" href="../index.php">Khám phá kho sách</a></div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/page-end.php'; ?>
