<?php
require_once __DIR__ . '/../app/page.php';
$currentUser = authCurrentUser();

require_once __DIR__ . '/../app/models/Books.php';
require_once __DIR__ . '/../app/models/Reviews.php';
require_once __DIR__ . '/../app/models/BorrowRecords.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$book = $id ? (new Books())->find($id) : null;

if ($book === null) {
    http_response_code(404);
    $pageTitle = 'Không tìm thấy sách — Thư Viện Sách';
} else {
    $reviewModel = new Reviews();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $currentUser = requireUser('../');
        requireFormToken('../', $currentUser);
        try {
            if (authPost('action') === 'borrow') {
                $recordId = (new BorrowRecords())->create((int) $currentUser['id'], $id, trim(authPost('notes')));
                $_SESSION['borrow_notice'] = 'Đăng ký mượn thành công.';
                authRedirect('../borrow/detail.php?id=' . $recordId);
            }
            if (authPost('action') !== 'review') {
                throw new DomainException('Thao tác không hợp lệ.');
            }
            $reviewModel->save($id, (int) $currentUser['id'], $currentUser['full_name'],
                (int) filter_var(authPost('rating'), FILTER_VALIDATE_INT), trim(authPost('comment')));
            authRedirect('detail.php?id=' . $id . '#reviews');
        } catch (DomainException $exception) {
            $error = $exception->getMessage();
        }
    }
    $pageTitle = $book['title'] . ' — Thư Viện Sách';
    $reviews = $reviewModel->forBook($id);
    $canReview = $currentUser && $reviewModel->canReview($id, (int) $currentUser['id']);
    $ownReview = $canReview ? $reviewModel->own($id, (int) $currentUser['id']) : null;
    $coverUrl = bookCoverUrl($book, '../');
    $reviewCount = count($reviews);
    $title = htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8');
    $author = htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8');
    $categoryNames = array_column($book['categories'], 'name');
    $categoryLabel = htmlspecialchars($categoryNames ? implode(', ', $categoryNames) : 'Chưa phân loại', ENT_QUOTES, 'UTF-8');
    $publisher = htmlspecialchars($book['publisher'] ?? 'Chưa cập nhật', ENT_QUOTES, 'UTF-8');
}

$activePage = 'books';
$breadcrumbTitle = 'Chi tiết sách';
$basePath = '../';
$useSiteStyles = false;
?>
<!doctype html>
<html lang="vi">
<?php require __DIR__ . '/../app/components/head.php'; ?>
<body class="bg-body-tertiary min-vh-100 d-flex flex-column">
  <?php require __DIR__ . '/../app/components/navbar.php'; ?>

  <main class="container flex-grow-1 pb-5">
    <?php require __DIR__ . '/../app/components/breadcrumb.php'; ?>

    <?php if ($book === null): ?>
      <h1 class="h2 fw-bold mb-3">Không tìm thấy sách</h1>
      <a class="btn btn-outline-secondary" href="../index.php">Quay lại kho sách</a>
    <?php else: ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
    <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
        <h1 class="h2 fw-bold mb-2"><?= $title ?></h1>
        <p class="text-body-secondary mb-0"><?= $author ?></p>
      </div>
      <a class="btn btn-outline-secondary" href="../index.php">Quay lại kho sách</a>
    </header>

    <section class="card shadow-sm overflow-hidden mb-4" aria-labelledby="book-info">
      <div class="row g-0">
        <div class="col-md-4 bg-dark text-warning d-flex align-items-center justify-content-center text-center p-5">
          <?php if ($coverUrl): ?>
          <img src="<?= e($coverUrl) ?>" class="img-fluid rounded" alt="Bìa <?= $title ?>">
          <?php else: ?>
          <div>
            <p class="small text-uppercase mb-3"><?= $author ?></p>
            <p class="fs-4 fw-semibold lh-sm mb-2"><?= $title ?></p>
            <p class="small text-uppercase mb-0"><?= $categoryLabel ?></p>
            <p class="small mt-3 mb-0"><?= $publisher ?></p>
          </div>
          <?php endif; ?>
        </div>
        <div class="col-md-8">
          <div class="card-body p-4">
            <div class="d-flex flex-wrap gap-1 mb-2">
              <?php foreach ($categoryNames ?: ['Chưa phân loại'] as $categoryName): ?>
                <span class="badge text-bg-primary"><?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?></span>
              <?php endforeach; ?>
            </div>
            <h2 class="h4" id="book-info">Thông tin sách</h2>
            <dl class="row mb-3">
              <dt class="col-sm-5">ISBN-13</dt>
              <dd class="col-sm-7"><?= htmlspecialchars($book['isbn'], ENT_QUOTES, 'UTF-8') ?></dd>
              <dt class="col-sm-5">Mã nội bộ</dt>
              <dd class="col-sm-7">#<?= (int) $book['id'] ?></dd>
              <dt class="col-sm-5">Tác giả</dt>
              <dd class="col-sm-7"><?= $author ?></dd>
              <dt class="col-sm-5">Nhà xuất bản</dt>
              <dd class="col-sm-7"><?= $publisher ?></dd>
              <dt class="col-sm-5">Năm xuất bản</dt>
              <dd class="col-sm-7"><?= $book['publish_year'] === null ? 'Chưa cập nhật' : (int) $book['publish_year'] ?></dd>
              <dt class="col-sm-5">Số lượng</dt>
              <dd class="col-sm-7"><?= (int) $book['available'] ?>/<?= (int) $book['total'] ?> bản còn sẵn</dd>
              <dt class="col-sm-5">Thời hạn mượn</dt>
              <dd class="col-sm-7">14 ngày</dd>
            </dl>
            <h3 class="h5">Mô tả</h3>
            <p><?= htmlspecialchars($book['description'] ?? 'Chưa cập nhật', ENT_QUOTES, 'UTF-8') ?></p>
            <?php if (!$currentUser && $book['available'] > 0): ?>
              <a class="btn btn-primary" href="../auth/login.php">Đăng nhập để mượn</a>
            <?php else: ?>
            <button id="borrow" class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#borrowModal"<?= $book['available'] <= 0 ? ' disabled' : '' ?>>
              <i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách
            </button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>

    <section class="card shadow-sm p-4 mb-4" id="reviews">
      <h2 class="h4">Bình luận và đánh giá</h2>
      <?php if ($reviewCount > 0): ?>
        <p><strong><?= number_format(array_sum(array_column($reviews, 'rating')) / $reviewCount, 1, ',', '.') ?>/10</strong> · <?= $reviewCount ?> lượt đánh giá</p>
      <?php else: ?>
        <p>Chưa có đánh giá.</p>
      <?php endif; ?>
      <div class="row">
        <div class="col-lg-8">
          <?php if ($canReview): ?>
          <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(authToken()) ?>">
            <h3 class="h5">Viết đánh giá</h3>
            <div class="mb-3">
              <label class="form-label" for="rating">Điểm (1–10)</label>
              <input class="form-control" id="rating" name="rating" type="number" min="1" max="10" step="1" required value="<?= e(authPost('rating') ?: ($ownReview['rating'] ?? '')) ?>">
            </div>
            <div class="mb-3">
              <label class="form-label" for="comment">Bình luận</label>
              <textarea class="form-control" id="comment" name="comment" rows="4" maxlength="1000" required><?= e(authPost('comment') ?: ($ownReview['comment'] ?? '')) ?></textarea>
            </div>
            <button class="btn btn-primary" name="action" value="review">Lưu đánh giá</button>
          </form>
          <?php else: ?><p class="text-body-secondary mb-0">Bạn có thể đánh giá sau khi đăng nhập, mượn và trả sách.</p><?php endif; ?>
        </div>
      </div>
    </section>

    <section class="card shadow-sm p-4">
      <h2 class="h4">Đánh giá của bạn đọc</h2>
      <?php foreach ($reviews as $review): ?>
        <?php $date = new DateTimeImmutable($review['review_date']); ?>
        <article class="border-top py-3">
          <p class="d-flex align-items-center gap-2 mb-1"><strong><?= htmlspecialchars($review['reviewer_name'], ENT_QUOTES, 'UTF-8') ?></strong><span class="badge text-bg-primary"><?= (int) $review['rating'] ?>/10</span></p>
          <p class="small text-body-secondary mb-2"><time datetime="<?= $date->format('Y-m-d') ?>"><?= $date->format('d/m/Y') ?></time></p>
          <p class="mb-0"><?= htmlspecialchars($review['comment'], ENT_QUOTES, 'UTF-8') ?></p>
        </article>
      <?php endforeach; ?>
    </section>
    <?php endif; ?>
  </main>

  <?php require __DIR__ . '/../app/components/footer.php'; ?>

  <?php if ($book && $book['available'] > 0 && $currentUser): ?>
  <div class="modal fade" id="borrowModal" tabindex="-1" aria-labelledby="borrowTitle" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(authToken()) ?>">
        <div class="modal-header"><h2 id="borrowTitle" class="modal-title fs-5">Đăng ký mượn sách</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button></div>
        <div class="modal-body">
          <p><?= $title ?></p>
          <label for="notes" class="form-label">Ghi chú (không bắt buộc)</label>
          <textarea id="notes" name="notes" class="form-control" maxlength="2000" rows="3"><?= e(authPost('notes')) ?></textarea>
        </div>
        <div class="modal-footer"><button class="btn btn-primary" name="action" value="borrow">Đăng ký mượn</button></div>
      </form>
    </div>
  </div>
  <?php endif; ?>
  <?php require __DIR__ . '/../app/components/bootstrap-scripts.php'; ?>
  <?php if ($currentUser && $book && $book['available'] > 0 && queryText('borrow') === '1'): ?>
    <script>
      if (window.bootstrap) {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('borrowModal')).show();
      }
    </script>
  <?php endif; ?>
</body>
</html>
