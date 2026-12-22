<?php
$pageTitle = 'Tài liệu số';
$pageDescription = 'Quản lý các tệp và tài liệu đã đăng.';
$basePath = '../../';
$activeAdminPage = 'documents';
require __DIR__ . '/../../app/components/admin-demo-data.php';
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <h2 class="h5 mb-0">Tài liệu đã đăng</h2><a class="btn btn-primary" href="form.php"><i class="bi bi-cloud-upload me-1"></i>Upload tài liệu</a>
</div>
<?php $searchPlaceholder = 'Tiêu đề, tác giả, tên tệp hoặc mã tài liệu';
require __DIR__ . '/../../app/components/admin-search.php'; ?>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Tài liệu</th>
          <th>Loại</th>
          <th>Lượt tải</th>
          <th class="text-end">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($demoDocuments as $id => $document): ?>
          <tr>
            <td>
              <div class="d-flex gap-3 align-items-center"><i class="bi bi-file-earmark-text text-primary fs-3"></i>
                <div><strong><?= $document['title'] ?></strong>
                  <div class="small text-body-secondary"><?= $document['author'] ?> · #<?= $id ?></div>
                  <div class="small text-body-secondary"><?= $document['fileName'] ?></div>
                </div>
              </div>
            </td>
            <td><?= $demoDocumentTypes[$document['documentType']] ?></td>
            <td><?= $document['downloads'] ?></td>
            <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="form.php?id=<?= $id ?>">Sửa</a> <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#adminDemoModal" aria-label="Tải tài liệu"><i class="bi bi-download"></i></button> <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#adminDemoModal" aria-label="Xóa tài liệu"><i class="bi bi-trash"></i></button></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>