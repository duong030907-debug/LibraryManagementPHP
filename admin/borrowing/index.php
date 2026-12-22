<?php
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/BorrowRecords.php';
$basePath = '../../';
$activeAdminPage = 'borrowing';
$currentUser = requireStaff($basePath);
$model = new BorrowRecords();
$query = queryText('q');
$mode = queryText('overdue') === '1' ? 'overdue' : queryText('view');
if (!in_array($mode, ['active', 'overdue', 'history'], true)) {
    $mode = 'active';
}
$pageTitle = 'Quản lý mượn trả';
$pageDescription = 'Theo dõi phiếu, giao sách, nhận sách và thu tiền phạt.';
$loans = $model->search((int) $currentUser['id'], true, $mode, $query, true);
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="d-flex flex-wrap gap-2 mb-3">
  <a class="btn btn-primary" href="form.php"><i class="bi bi-plus-lg me-1"></i>Tạo phiếu mượn</a>
  <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#loanCodeModal">Nhập mã mượn/trả</button>
  <?php foreach (['active' => 'Đang mượn / chờ lấy', 'overdue' => 'Quá hạn', 'history' => 'Tất cả phiếu'] as $view => $label): ?>
    <a class="btn btn-<?= $mode === $view ? 'primary' : 'outline-secondary' ?>" href="?view=<?= e($view) ?>&amp;q=<?= rawurlencode($query) ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</div>
<?php
$searchPlaceholder = 'Tên sách, người mượn, mã phiếu, mã lấy hoặc mã trả';
$searchFilters = ['view' => $mode];
require __DIR__ . '/../../app/components/admin-search.php';
?>
<div class="card shadow-sm"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Phiếu</th><th>Người mượn</th><th>Sách</th><th>Ngày mượn</th><th>Hạn trả</th><th>Ngày trả</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
    <tbody>
    <?php foreach ($loans as $loan): $id = (int) $loan['id']; ?>
      <tr>
        <td>#<?= $id ?></td>
        <td><a href="../users/history.php?id=<?= (int) $loan['user_id'] ?>&amp;from=<?= $mode === 'overdue' ? 'overdue' : 'borrowing' ?>"><?= e($loan['full_name']) ?></a></td>
        <td><?= e($loan['title']) ?></td>
        <td><?= displayDate($loan['borrow_date']) ?></td><td><?= displayDate($loan['due_date']) ?></td><td><?= displayDate($loan['return_date']) ?></td>
        <td><?php require __DIR__ . '/../../app/components/loan-status.php'; ?></td>
        <td class="text-end text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= $id ?>">Xem</a>
          <?php if ($loan['status'] === 'PENDING' || $loan['status'] === 'ACTIVE'): ?>
            <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#loanCodeModal" data-loan-id="<?= $id ?>" data-loan-action="<?= $loan['status'] === 'PENDING' ? 'pickup' : 'return' ?>"><?= $loan['status'] === 'PENDING' ? 'Giao sách' : 'Nhận trả' ?></button>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$loans): ?><tr><td colspan="8" class="text-center text-body-secondary py-4">Không tìm thấy phiếu mượn.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div></div>
<?php require __DIR__ . '/../../app/components/admin-code-modal.php'; ?>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
