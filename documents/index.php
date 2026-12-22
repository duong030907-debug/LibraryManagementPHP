<?php
require_once __DIR__ . '/../app/page.php';
require_once __DIR__ . '/../app/models/Documents.php';
$basePath = '../';
$currentUser = authCurrentUser();
$pageTitle = 'Thư viện tài liệu số';
$activePage = 'documents';
$canManage = authCanManage($currentUser);
$model = new Documents();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$canManage || !authValidToken()) {
        showError(403, $basePath, $currentUser);
    }
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$id) {
        showError(404, $basePath, $currentUser);
    }
    if (!$model->delete($id)) {
        showError(404, $basePath, $currentUser);
    }
    $_SESSION['document_notice'] = 'Đã xóa tài liệu.';
    authRedirect('index.php');
}
$notice = $_SESSION['document_notice'] ?? '';
unset($_SESSION['document_notice']);
$query = queryText('q');
$type = queryText('type');
if (!isset(Documents::TYPES[$type])) {
    $type = '';
}
$documents = $model->search($query, $type);
require __DIR__ . '/../app/components/page-start.php';
?>
<header class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
  <div><h1 class="h2 fw-bold"><?= e($pageTitle) ?></h1><p class="text-body-secondary mb-0">Tra cứu, đọc và tải tài liệu học tập.</p></div>
  <?php if ($currentUser): ?>
    <a href="upload.php" class="btn btn-primary"><i class="bi bi-cloud-arrow-up me-1"></i>Tải lên tài liệu</a>
  <?php else: ?>
    <a href="../auth/login.php" class="btn btn-outline-primary">Đăng nhập để tải lên</a>
  <?php endif; ?>
</header>
<?php if ($notice): ?><div class="alert alert-success" role="status"><?= e($notice) ?></div><?php endif; ?>
<form method="get" class="card shadow-sm p-3 mb-4">
  <div class="row g-2">
    <div class="col-md-7"><label class="visually-hidden" for="doc-search">Tìm tài liệu</label><input type="search" id="doc-search" class="form-control" name="q" value="<?= e($query) ?>" placeholder="Tìm theo tên, tác giả hoặc tên tệp..."></div>
    <div class="col-md-3"><label class="visually-hidden" for="doc-type">Loại tài liệu</label><select id="doc-type" name="type" class="form-select">
      <option value="">Tất cả loại tài liệu</option>
      <?php foreach (Documents::TYPES as $key => $label): ?><option value="<?= e($key) ?>"<?= $type === $key ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
    </select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i>Tìm kiếm</button></div>
  </div>
</form>
<p class="small text-body-secondary">Tìm thấy <?= count($documents) ?> tài liệu</p>
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
  <?php foreach ($documents as $document): ?>
    <?php $pdf = $document['content_type'] === 'application/pdf'; ?>
    <div class="col">
      <article class="card h-100 shadow-sm">
        <div class="card-body d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <i class="bi <?= $pdf ? 'bi-file-earmark-pdf text-danger' : 'bi-file-earmark-word text-primary' ?> display-5" aria-hidden="true"></i>
            <?php if ($canManage): ?>
              <form method="post" onsubmit="return confirm('Xóa tài liệu này?')">
                <input type="hidden" name="csrf_token" value="<?= e(authToken()) ?>">
                <input type="hidden" name="id" value="<?= (int) $document['id'] ?>">
                <button class="btn btn-outline-danger btn-sm" type="submit" aria-label="Xóa tài liệu"><i class="bi bi-trash"></i></button>
              </form>
            <?php endif; ?>
          </div>
          <div class="mb-2"><span class="badge text-bg-secondary"><?= e(Documents::TYPES[$document['document_type']] ?? $document['document_type']) ?></span></div>
          <h2 class="h5 text-break"><?= e($document['title']) ?></h2>
          <?php if ($document['author']): ?><p class="small text-body-secondary mb-2"><i class="bi bi-person me-1"></i><?= e($document['author']) ?></p><?php endif; ?>
          <p class="text-break"><?= e($document['description'] ?: 'Chưa có mô tả.') ?></p>
          <p class="small text-body-secondary text-break mt-auto mb-3"><?= e($document['file_name']) ?> · <?= number_format($document['file_size'] / 1024, 1, ',', '.') ?> KB · <?= (int) $document['download_count'] ?> lượt tải</p>
          <div class="d-flex gap-2 flex-wrap">
            <?php if ($pdf): ?><a class="btn btn-outline-primary" href="download.php?id=<?= (int) $document['id'] ?>" target="_blank" rel="noopener">Xem PDF</a><?php endif; ?>
            <a class="btn btn-primary" href="download.php?id=<?= (int) $document['id'] ?>&amp;download=1"><i class="bi bi-download me-1"></i>Tải xuống</a>
          </div>
        </div>
      </article>
    </div>
  <?php endforeach; ?>
</div>
<?php if (!$documents): ?>
  <div class="card shadow-sm text-center p-5"><i class="bi bi-file-earmark-text display-5 text-secondary"></i><h2 class="h5 mt-3">Không có tài liệu phù hợp</h2></div>
<?php endif; ?>
<?php require __DIR__ . '/../app/components/page-end.php'; ?>
