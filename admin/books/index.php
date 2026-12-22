<?php
$pageTitle = 'Kho sách';
$pageDescription = 'Quản lý danh mục sách và số lượng bản sách.';
$basePath = '../../';
$activeAdminPage = 'books';
require __DIR__ . '/../../app/components/admin-demo-data.php';
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="d-flex justify-content-between align-items-center gap-2 mb-3">
  <h2 class="h5 mb-0">Danh mục hiện có <span class="badge bg-primary-subtle text-primary-emphasis">3 đầu sách</span></h2><a class="btn btn-primary" href="form.php"><i class="bi bi-plus-lg me-1"></i>Thêm sách</a>
</div>
<?php $searchPlaceholder = 'Tên sách, tác giả, ISBN hoặc mã nội bộ';
require __DIR__ . '/../../app/components/admin-search.php'; ?>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Tên sách</th>
          <th>Tác giả</th>
          <th>Thể loại</th>
          <th>Tồn kho</th>
          <th class="text-end">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($demoBooks as $id => $book): ?>
          <tr>
            <td><strong><?= $book['title'] ?></strong>
              <div class="small text-body-secondary">ISBN-13: <?= $book['isbn'] ?></div>
              <div class="small text-body-secondary">Mã nội bộ #<?= $id ?></div>
            </td>
            <td><?= $book['author'] ?></td>
            <td><span class="badge bg-primary-subtle text-primary-emphasis"><?= $book['category'] ?></span></td>
            <td class="text-nowrap"><?= $book['availableCopies'] ?>/<?= $book['totalCopies'] ?></td>
            <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa</a> <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#adminDemoModal" aria-label="Xóa sách"><i class="bi bi-trash"></i></button></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>