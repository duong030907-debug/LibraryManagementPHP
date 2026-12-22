<?php
$pageTitle = 'Thống kê & Báo cáo';
$pageDescription = 'Tổng quan hoạt động thư viện và tình trạng kho sách.';
$basePath = '../';
$activeAdminPage = 'reports';
require __DIR__ . '/../app/components/admin-start.php';
?>
<div class="row row-cols-1 row-cols-sm-2 row-cols-xxl-4 g-3 mb-4">
  <?php foreach ([['journal-check', 'Lượt mượn tháng này', '24'], ['arrow-return-left', 'Lượt trả tháng này', '18'], ['clock-history', 'Phiếu quá hạn', '1'], ['cash-coin', 'Tiền phạt đã thu', '12.000 ₫']] as [$statIcon, $statLabel, $statValue]) require __DIR__ . '/../app/components/admin-stat-card.php'; ?>
</div>
<section class="card shadow-sm mb-4">
  <div class="card-body">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
      <div><h2 class="h5 fw-bold">Lượt mượn sách trong tháng</h2><p class="small text-body-secondary mb-0">Tháng 12/2026 · 24 lượt mượn, không tính phiếu chưa lấy.</p></div>
      <div><label class="form-label small" for="reportMonth">Tháng / năm</label><div class="input-group"><input type="month" class="form-control" id="reportMonth" value="2026-12"><button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#adminDemoModal">Xem thống kê</button></div></div>
    </div>
    <?php foreach ([['Tuần 1', '01–07', 8, 100], ['Tuần 2', '08–14', 7, 87.5], ['Tuần 3', '15–21', 6, 75], ['Tuần 4', '22–28', 3, 37.5], ['Tuần 5', '29–31', 0, 0]] as [$week, $days, $value, $width]): ?>
      <div class="row g-2 align-items-center mb-3">
        <div class="col-4 col-md-3 small"><strong><?= $week ?></strong><span class="text-body-secondary d-block">Ngày <?= $days ?></span></div>
        <div class="col"><div class="progress" role="progressbar" aria-label="<?= $week ?>: <?= $value ?> lượt" aria-valuenow="<?= $value ?>" aria-valuemin="0" aria-valuemax="8"><div class="progress-bar" style="width: <?= $width ?>%;"></div></div></div>
        <div class="col-2 text-end fw-semibold"><?= $value ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<div class="row g-3">
  <section class="col-12 col-xxl-6">
    <div class="card shadow-sm h-100">
      <div class="card-body pb-0"><h2 class="h5 fw-bold">Tình trạng kho sách</h2></div>
      <div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Chỉ tiêu</th><th>Số lượng</th><th>Ý nghĩa</th></tr></thead><tbody>
        <?php foreach ([['Tổng đầu sách', 3, 'Đầu sách trong danh mục'], ['Tổng số bản sách', 16, 'Toàn bộ bản sách'], ['Sách còn sẵn', 13, 'Có thể cho mượn'], ['Sách không khả dụng', 3, 'Đang mượn hoặc chờ lấy'], ['Tài khoản người dùng', 3, 'Tất cả vai trò'], ['Tài liệu số', 2, 'Tài liệu đã đăng']] as [$label, $value, $description]): ?>
          <tr><td><?= $label ?></td><td class="fw-semibold"><?= $value ?></td><td class="text-body-secondary small"><?= $description ?></td></tr>
        <?php endforeach; ?>
      </tbody></table></div>
    </div>
  </section>
  <section class="col-12 col-xxl-6">
    <div class="card shadow-sm h-100">
      <div class="card-body pb-0"><h2 class="h5 fw-bold">Top sách được mượn nhiều</h2></div>
      <div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>#</th><th>Tên sách</th><th>Tác giả</th><th>Lượt mượn</th></tr></thead><tbody>
        <tr><td>1</td><td class="fw-semibold">Clean Code</td><td>Robert C. Martin</td><td>11</td></tr>
        <tr><td>2</td><td class="fw-semibold">How to Win Friends and Influence People</td><td>Dale Carnegie</td><td>8</td></tr>
        <tr><td>3</td><td class="fw-semibold">Effective Java</td><td>Joshua Bloch</td><td>5</td></tr>
      </tbody></table></div>
    </div>
  </section>
</div>
<a class="btn btn-outline-primary mt-3" href="borrowing/index.php?overdue=1"><i class="bi bi-clock-history me-1"></i>Xem phiếu quá hạn</a>
<?php require __DIR__ . '/../app/components/admin-end.php'; ?>
