<?php
$pageTitle = 'Quản lý phản hồi';
$pageDescription = 'Xem và xử lý phản hồi ẩn danh của bạn đọc.';
$basePath = '../../';
$activeAdminPage = 'feedback';
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="card shadow-sm">
  <div class="card-body">
    <h2 class="h5 fw-bold">Tất cả phản hồi</h2>
    <p class="small text-body-secondary mb-0"><i class="bi bi-shield-lock me-1"></i>Phản hồi ẩn danh · 2 phản hồi</p>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Mã</th>
          <th>Tiêu đề và nội dung</th>
          <th>Ngày gửi</th>
          <th>Trạng thái</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>#1</td>
          <td><strong>Mở rộng giờ đọc sách</strong>
            <p class="text-body-secondary small mb-0">Mong thư viện mở thêm khung giờ vào buổi chiều.</p>
          </td>
          <td class="text-nowrap">2026-12-21</td>
          <td><span class="badge text-bg-warning">Chưa xử lý</span></td>
          <td><button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#adminDemoModal"><i class="bi bi-check-circle me-1"></i>Xử lý</button></td>
        </tr>
        <tr>
          <td>#2</td>
          <td><strong>Thêm tài liệu lập trình</strong>
            <p class="text-body-secondary small mb-0">Đề xuất bổ sung giáo trình lập trình web.</p>
          </td>
          <td class="text-nowrap">2026-12-19</td>
          <td><span class="badge text-bg-success">Đã xử lý</span></td>
          <td class="text-body-secondary">—</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>