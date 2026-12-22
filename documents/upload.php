<?php
require_once __DIR__ . '/../app/page.php';
require_once __DIR__ . '/../app/models/Documents.php';
$basePath = '../';
$currentUser = requireUser($basePath);
$pageTitle = 'Tải lên tài liệu số';
$activePage = 'documents';
$title = $author = $description = $error = '';
$type = 'TEXTBOOK';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim(authPost('title'));
    $author = trim(authPost('author'));
    $description = trim(authPost('description'));
    $type = authPost('type');
    if (!authValidToken()) {
        http_response_code(400);
        $error = 'Phiên gửi không hợp lệ hoặc tệp vượt giới hạn của máy chủ.';
    } else {
        try {
            (new Documents())->upload((int) $currentUser['id'], $title, $author, $description, $type, $_FILES['file'] ?? []);
            $_SESSION['document_notice'] = 'Đã tải lên tài liệu.';
            authRedirect('index.php');
        } catch (DomainException $exception) {
            $error = $exception->getMessage();
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $error = 'Không thể lưu tài liệu. Vui lòng thử lại.';
        }
    }
}
require __DIR__ . '/../app/components/page-start.php';
?>
<header class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
  <h1 class="h2 fw-bold mb-0"><?= e($pageTitle) ?></h1>
  <a class="btn btn-outline-secondary" href="index.php"><i class="bi bi-arrow-left me-1"></i>Danh sách tài liệu</a>
</header>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <section class="card shadow-sm p-4">
      <h2 class="h5">Thông tin tài liệu</h2>
      <p class="text-body-secondary">PDF, DOC, DOCX · Tối đa 50 MB.</p>
      <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(authToken()) ?>">
        <div class="mb-3"><label class="form-label" for="file">Tệp tài liệu</label><input class="form-control" id="file" type="file" name="file" accept=".pdf,.doc,.docx" required></div>
        <div class="mb-3"><label class="form-label" for="title">Tiêu đề</label><input class="form-control" id="title" name="title" maxlength="255" value="<?= e($title) ?>" required></div>
        <div class="row g-3 mb-3">
          <div class="col-md-6"><label class="form-label" for="author">Tác giả</label><input class="form-control" id="author" name="author" maxlength="255" value="<?= e($author) ?>"></div>
          <div class="col-md-6"><label class="form-label" for="type">Loại tài liệu</label><select class="form-select" name="type" id="type">
            <?php foreach (Documents::TYPES as $key => $label): ?><option value="<?= e($key) ?>"<?= $type === $key ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
          </select></div>
        </div>
        <div class="mb-3"><label class="form-label" for="description">Mô tả</label><textarea class="form-control" id="description" name="description" maxlength="5000" rows="4"><?= e($description) ?></textarea></div>
        <div class="d-flex justify-content-end gap-2"><a href="index.php" class="btn btn-outline-secondary">Hủy</a><button type="submit" class="btn btn-primary"><i class="bi bi-cloud-arrow-up me-1"></i>Lưu tài liệu</button></div>
      </form>
    </section>
  </div>
</div>
<?php require __DIR__ . '/../app/components/page-end.php'; ?>
