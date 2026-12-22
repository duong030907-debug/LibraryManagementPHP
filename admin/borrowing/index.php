<?php
$pageTitle = 'Mượn và trả';
$pageDescription = 'Quản lý phiếu chờ lấy sách, đang mượn, quá hạn và tiền phạt.';
$basePath = '../../';
$activeAdminPage = 'borrowing';
require __DIR__ . '/../../app/components/admin-demo-data.php';
$overdueOnly = ($_GET['overdue'] ?? '') === '1';
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="d-flex flex-wrap gap-2 justify-content-end mb-3">
  <a class="btn btn-<?= $overdueOnly ? 'primary' : 'outline-primary' ?>" href="index.php<?= $overdueOnly ? '' : '?overdue=1' ?>"><i class="bi bi-funnel me-1"></i><?= $overdueOnly ? 'Bỏ lọc quá hạn' : 'Lọc quá hạn (1)' ?></a>
  <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#loanCodeModal"><i class="bi bi-keyboard me-1"></i>Nhập mã mượn/trả</button>
  <a class="btn btn-primary" href="form.php"><i class="bi bi-plus-lg me-1"></i>Tạo phiếu mượn</a>
</div>
<?php $searchPlaceholder = 'Tên sách, người mượn, mã phiếu, mã lấy hoặc mã trả';
require __DIR__ . '/../../app/components/admin-search.php'; ?>
<?php if (!$overdueOnly): ?>
  <section class="card shadow-sm mb-3">
    <div class="card-body">
      <h2 class="h5 fw-bold mb-3">Phiếu chờ lấy sách</h2>
      <?php foreach ($demoBorrows as $id => $record): if ($record['status'] !== 'PENDING') continue; ?>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border rounded-3 p-3">
          <div>
            <div class="small text-body-secondary">Phiếu #<?= $id ?></div><a class="fw-semibold text-decoration-none" href="../users/history.php?id=<?= $record['user'] ?>&amp;from=borrowing"><?= $demoUsers[$record['user']]['fullName'] ?></a>
            <div><?= $demoBooks[$record['book']]['title'] ?></div>
          </div>
          <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#pickupModal">Giao sách</button>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>
<section class="card shadow-sm mb-3">
  <div class="card-body pb-0">
    <h2 class="h5 fw-bold"><?= $overdueOnly ? 'Phiếu mượn quá hạn' : 'Phiếu đang mượn / quá hạn' ?></h2>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Người mượn</th>
          <th>Sách</th>
          <th>Ngày mượn</th>
          <th>Hạn trả</th>
          <th>Trạng thái</th>
          <th>Tiền phạt dự kiến</th>
          <th class="text-end">Xử lý</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($demoBorrows as $id => $record): if (!in_array($record['status'], $overdueOnly ? ['OVERDUE'] : ['ACTIVE', 'OVERDUE'], true)) continue; ?>
          <tr>
            <td><a class="text-decoration-none fw-semibold" href="../users/history.php?id=<?= $record['user'] ?>&amp;from=<?= $overdueOnly ? 'overdue' : 'borrowing' ?>"><i class="bi bi-person-circle me-1"></i><?= $demoUsers[$record['user']]['fullName'] ?></a>
              <div class="small text-body-secondary">#<?= $id ?> · @<?= $demoUsers[$record['user']]['username'] ?></div>
            </td>
            <td><?= $demoBooks[$record['book']]['title'] ?></td>
            <td class="text-nowrap"><?= $record['borrowDate'] ?></td>
            <td class="text-nowrap"><?= $record['dueDate'] ?></td>
            <td><?php $status = $record['status'];
                require __DIR__ . '/../../app/components/admin-status.php'; ?></td>
            <td class="text-nowrap"><?= $record['fine'] ? number_format($record['fine'], 0, ',', '.') . ' ₫' : '—' ?><?php if ($record['fine']): ?><div class="small text-body-secondary">2.000 ₫ / ngày trễ</div><?php endif; ?></td>
            <td>
              <div class="d-flex flex-wrap gap-1 justify-content-end"><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= $id ?>">Xem</a><a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa</a><button class="btn btn-sm btn-outline-danger" type="button" aria-label="Xóa phiếu" data-bs-toggle="modal" data-bs-target="#adminDemoModal"><i class="bi bi-trash"></i></button><button class="btn btn-sm btn-primary text-nowrap" type="button" data-bs-toggle="modal" data-bs-target="#returnModal">Xác nhận trả</button></div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php if (!$overdueOnly): ?>
  <section class="card shadow-sm">
    <div class="card-body pb-0">
      <h2 class="h5 fw-bold">Lịch sử mượn trả và tiền phạt</h2>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Người mượn</th>
            <th>Sách</th>
            <th>Mượn</th>
            <th>Trả</th>
            <th>Trạng thái</th>
            <th>Tiền phạt</th>
            <th class="text-end">Chi tiết</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($demoBorrows as $id => $record): ?>
            <tr>
              <td><a class="text-decoration-none" href="../users/history.php?id=<?= $record['user'] ?>&amp;from=borrowing"><?= $demoUsers[$record['user']]['fullName'] ?></a>
                <div class="small text-body-secondary">#<?= $id ?></div>
              </td>
              <td><?= $demoBooks[$record['book']]['title'] ?></td>
              <td class="text-nowrap"><?= $record['borrowDate'] ?></td>
              <td class="text-nowrap"><?= $record['returnDate'] ?></td>
              <td><?php $status = $record['status'];
                  require __DIR__ . '/../../app/components/admin-status.php'; ?></td>
              <td class="text-nowrap"><?= $record['fine'] ? number_format($record['fine'], 0, ',', '.') . ' ₫' : '—' ?><?php if ($record['status'] === 'RETURNED_LATE'): ?><div class="small text-danger"><?= $record['paid'] ? 'Đã thu' : 'Chưa thu' ?></div><?php endif; ?></td>
              <td>
                <div class="d-flex flex-wrap gap-1 justify-content-end"><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= $id ?>">Xem</a><?php if (in_array($record['status'], ['ACTIVE', 'OVERDUE'], true)): ?><a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa</a><?php endif; ?><button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#adminDemoModal">Xóa</button><?php if ($record['status'] === 'RETURNED_LATE' && !$record['paid']): ?><button class="btn btn-sm btn-outline-primary text-nowrap" type="button" data-bs-toggle="modal" data-bs-target="#adminDemoModal">Thu phạt</button><?php endif; ?></div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/../../app/components/admin-code-modal.php';
require __DIR__ . '/../../app/components/admin-end.php'; ?>