<?php
$pageTitle = 'Thống kê & Báo cáo';
$pageDescription = 'Tổng quan hoạt động thư viện và tình trạng kho sách.';
$basePath = '../';
$activeAdminPage = 'reports';
require_once __DIR__ . '/../app/admin.php';
require_once __DIR__ . '/../app/models/Reports.php';
$currentUser = requireStaff($basePath);
$month = queryText('month');
if (!preg_match('/^[1-9][0-9]{3}-(?:0[1-9]|1[0-2])$/D', $month) || $month === '9999-12') {
    $month = date('Y-m');
}
$start = new DateTimeImmutable($month . '-01');
$end = $start->modify('+1 month')->format('Y-m-d');
$model = new Reports();
$inventory = $model->inventory();
$loans = $model->loans($start->format('Y-m-d'), $end);
$weeks = $model->weeks($start->format('Y-m-d'), $end);
$top = $model->topBooks();
$max = max([1, ...array_values($weeks)]);
$days = (int) $start->format('t');
require __DIR__ . '/../app/components/admin-start.php';
?>
<div class="row row-cols-1 row-cols-sm-2 row-cols-xxl-4 g-3 mb-4">
  <?php foreach ([
      ['journal-check', 'Lượt mượn trong tháng', array_sum($weeks)],
      ['arrow-return-left', 'Lượt trả trong tháng', $loans['returned']],
      ['clock-history', 'Phiếu quá hạn', $loans['overdue']],
      ['cash-coin', 'Tiền phạt đã thu', number_format((float) $loans['paid'], 0, ',', '.') . ' ₫'],
  ] as [$statIcon, $statLabel, $statValue]): ?>
    <div class="col">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <div class="d-flex align-items-center gap-3">
            <span class="bg-primary-subtle text-primary rounded-3 p-3"><i class="bi bi-<?= $statIcon ?> fs-5" aria-hidden="true"></i></span>
            <div><div class="small text-body-secondary mb-1"><?= $statLabel ?></div><strong class="fs-3"><?= $statValue ?></strong></div>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<section class="card shadow-sm mb-4">
  <div class="card-body">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
      <div><h2 class="h5 fw-bold">Lượt mượn sách trong tháng</h2><p class="small text-body-secondary mb-0">Tháng <?= $start->format('m/Y') ?> · <?= array_sum($weeks) ?> lượt mượn, không tính phiếu chưa lấy.</p></div>
      <form action="reports.php" method="get"><label class="form-label small" for="reportMonth">Tháng / năm</label><div class="input-group"><input type="month" class="form-control" id="reportMonth" name="month" value="<?= e($month) ?>" required><button type="submit" class="btn btn-outline-primary">Xem thống kê</button></div></form>
    </div>
    <?php for ($week = 1, $first = 1; $first <= $days; $week++, $first += 7):
      $value = (int) ($weeks[$week] ?? 0);
      $width = 100 * $value / $max;
      $range = sprintf('%02d–%02d', $first, min($days, $first + 6)); ?>
      <div class="row g-2 align-items-center mb-3">
        <div class="col-4 col-md-3 small"><strong>Tuần <?= $week ?></strong><span class="text-body-secondary d-block">Ngày <?= $range ?></span></div>
        <div class="col"><div class="progress" role="progressbar" aria-label="Tuần <?= $week ?>: <?= $value ?> lượt" aria-valuenow="<?= $value ?>" aria-valuemin="0" aria-valuemax="<?= $max ?>"><div class="progress-bar" style="width: <?= $width ?>%;"></div></div></div>
        <div class="col-2 text-end fw-semibold"><?= $value ?></div>
      </div>
    <?php endfor; ?>
  </div>
</section>
<div class="row g-3">
  <section class="col-12 col-xxl-6">
    <div class="card shadow-sm h-100">
      <div class="card-body pb-0"><h2 class="h5 fw-bold">Tình trạng kho sách</h2></div>
      <div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Chỉ tiêu</th><th>Số lượng</th><th>Ý nghĩa</th></tr></thead><tbody>
        <?php foreach ([['Tổng đầu sách', $inventory['titles'], 'Đầu sách trong danh mục'], ['Tổng số bản sách', $inventory['total'], 'Toàn bộ bản sách'], ['Sách còn sẵn', $inventory['available'], 'Có thể cho mượn'], ['Sách không khả dụng', $inventory['total'] - $inventory['available'], 'Đang mượn hoặc chờ lấy'], ['Tài khoản người dùng', $inventory['users'], 'Tất cả vai trò'], ['Tài liệu số', $inventory['documents'], 'Tài liệu đã đăng']] as [$label, $value, $description]): ?>
          <tr><td><?= $label ?></td><td class="fw-semibold"><?= $value ?></td><td class="text-body-secondary small"><?= $description ?></td></tr>
        <?php endforeach; ?>
      </tbody></table></div>
    </div>
  </section>
  <section class="col-12 col-xxl-6">
    <div class="card shadow-sm h-100">
      <div class="card-body pb-0"><h2 class="h5 fw-bold">Top sách được mượn nhiều</h2></div>
      <div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>#</th><th>Tên sách</th><th>Tác giả</th><th>Lượt mượn</th></tr></thead><tbody>
        <?php foreach ($top as $index => $book): ?>
          <tr><td><?= $index + 1 ?></td><td class="fw-semibold"><?= e($book['title']) ?></td><td><?= e($book['author']) ?></td><td><?= (int) $book['loans'] ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$top): ?><tr><td colspan="4" class="text-center text-body-secondary py-4">Chưa có lượt mượn.</td></tr><?php endif; ?>
      </tbody></table></div>
    </div>
  </section>
</div>
<a class="btn btn-outline-primary mt-3" href="borrowing/index.php?overdue=1"><i class="bi bi-clock-history me-1"></i>Xem phiếu quá hạn</a>
<?php require __DIR__ . '/../app/components/admin-end.php'; ?>
