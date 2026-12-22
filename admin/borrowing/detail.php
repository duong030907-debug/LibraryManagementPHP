<?php
$basePath = '../../';
$activeAdminPage = 'borrowing';
require __DIR__ . '/../../app/components/admin-demo-data.php';
$id = (int) ($_GET['id'] ?? 101);
$record = $demoBorrows[$id] ?? null;
$pageTitle = 'Chi tiết phiếu mượn';
require __DIR__ . '/../../app/components/admin-start.php';
?>
<a class="btn btn-outline-secondary mb-3" href="index.php"><i class="bi bi-arrow-left me-1"></i>Quay lại</a>
<?php if ($record): ?>
  <section class="card shadow-sm">
    <div class="card-body p-4">
      <h2 class="h5 mb-4">Phiếu #<?= $id ?> <?php $status = $record['status'];
                                            require __DIR__ . '/../../app/components/admin-status.php'; ?></h2>
      <dl class="row mb-0">
        <dt class="col-sm-4">Sách</dt>
        <dd class="col-sm-8"><?= $demoBooks[$record['book']]['title'] ?></dd>
        <dt class="col-sm-4">Người mượn</dt>
        <dd class="col-sm-8"><a href="../users/history.php?id=<?= $record['user'] ?>&amp;from=borrowing"><?= $demoUsers[$record['user']]['fullName'] ?></a></dd>
        <?php foreach (['borrowDate' => 'Ngày mượn', 'dueDate' => 'Hạn trả', 'returnDate' => 'Ngày trả', 'notes' => 'Ghi chú'] as $key => $label): ?><dt class="col-sm-4"><?= $label ?></dt>
          <dd class="col-sm-8"><?= $record[$key] ?: '—' ?></dd><?php endforeach; ?>
        <dt class="col-sm-4">Tiền phạt</dt>
        <dd class="col-sm-8"><?= number_format($record['fine'], 0, ',', '.') ?> ₫</dd>
      </dl>
      <div class="d-flex flex-wrap gap-2 border-top pt-3 mt-3">
        <?php if ($record['status'] === 'PENDING'): ?><button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#pickupModal">Giao sách</button><?php endif; ?>
        <?php if (in_array($record['status'], ['ACTIVE', 'OVERDUE'], true)): ?><a class="btn btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa phiếu</a><button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#returnModal">Xác nhận trả</button><?php endif; ?>
        <?php if ($record['status'] === 'RETURNED_LATE' && !$record['paid']): ?><button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#adminDemoModal">Thu phạt</button><?php endif; ?>
      </div>
    </div>
  </section>
<?php else: ?><div class="alert alert-warning">Không tìm thấy phiếu mẫu.</div><?php endif; ?>
<?php require __DIR__ . '/../../app/components/admin-code-modal.php';
require __DIR__ . '/../../app/components/admin-end.php'; ?>