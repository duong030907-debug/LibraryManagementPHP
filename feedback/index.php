<?php
require_once __DIR__ . '/../app/page.php';
require_once __DIR__ . '/../app/models/Feedback.php';
$basePath = '../';
$currentUser = requireUser($basePath);
$pageTitle = 'Phản hồi';
$activePage = 'feedback';
$title = $content = $error = '';
$notice = $_SESSION['feedback_notice'] ?? '';
unset($_SESSION['feedback_notice']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim(authPost('title'));
    $content = trim(authPost('content'));
    if (!authValidToken()) {
        http_response_code(400);
        $error = 'Phiên gửi không hợp lệ. Vui lòng thử lại.';
    } else {
        try {
            (new Feedback())->send($title, $content);
            $_SESSION['feedback_notice'] = 'Đã gửi phản hồi.';
            authRedirect('index.php');
        } catch (DomainException $exception) {
            $error = $exception->getMessage();
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $error = 'Không thể gửi phản hồi. Vui lòng thử lại.';
        }
    }
}
require __DIR__ . '/../app/components/page-start.php';
?>
<h1 class="h2 fw-bold"><?= e($pageTitle) ?></h1>
<p class="text-body-secondary mb-4">Gửi ý kiến ẩn danh. Hệ thống không lưu tên hoặc mã tài khoản của người gửi.</p>
<?php if ($notice): ?><div class="alert alert-success" role="status"><?= e($notice) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
<div class="row">
  <div class="col-lg-8">
    <section class="card shadow-sm p-4">
      <h2 class="h5 mb-3">Gửi phản hồi</h2>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(authToken()) ?>">
        <div class="mb-3"><label class="form-label" for="feedback-title">Tiêu đề</label><input class="form-control" id="feedback-title" name="title" maxlength="150" value="<?= e($title) ?>" required></div>
        <div class="mb-3"><label class="form-label" for="feedback-content">Nội dung</label><textarea class="form-control" id="feedback-content" name="content" maxlength="2000" rows="5" required><?= e($content) ?></textarea></div>
        <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Gửi phản hồi</button>
      </form>
    </section>
  </div>
</div>
<?php require __DIR__ . '/../app/components/page-end.php'; ?>
