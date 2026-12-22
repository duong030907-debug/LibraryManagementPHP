<?php
require_once __DIR__ . '/../app/auth.php';
$currentUser = authCurrentUser();

require_once __DIR__ . '/../app/models/Books.php';
require_once __DIR__ . '/../app/models/Reviews.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$book = $id ? (new Books())->find($id) : null;

if ($book === null) {
    http_response_code(404);
    $pageTitle = 'Không tìm thấy sách — Thư Viện Sách';
} else {
    $pageTitle = $book['title'] . ' — Thư Viện Sách';
    $reviews = (new Reviews())->forBook($id);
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
$modalId = 'borrowPreview';
$modalTitle = 'Bản xem trước giao diện';
$modalMessage = 'Chức năng mượn sách chưa được kết nối với hệ thống.';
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
          <div>
            <p class="small text-uppercase mb-3"><?= $author ?></p>
            <p class="fs-4 fw-semibold lh-sm mb-2"><?= $title ?></p>
            <p class="small text-uppercase mb-0"><?= $categoryLabel ?></p>
            <p class="small mt-3 mb-0"><?= $publisher ?></p>
          </div>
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
            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#borrowPreview"<?= $book['available'] <= 0 ? ' disabled' : '' ?>>
              <i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách
            </button>
          </div>
        </div>
      </div>
    </section>

    <section class="card shadow-sm p-4 mb-4">
      <h2 class="h4">Bình luận và đánh giá</h2>
      <?php if ($reviewCount > 0): ?>
        <p><strong><?= number_format(array_sum(array_column($reviews, 'rating')) / $reviewCount, 1, ',', '.') ?>/10</strong> · <?= $reviewCount ?> lượt đánh giá</p>
      <?php else: ?>
        <p>Chưa có đánh giá.</p>
      <?php endif; ?>
      <div class="row">
        <div class="col-lg-8">
          <form aria-describedby="review-preview">
            <h3 class="h5">Viết đánh giá</h3>
            <div class="mb-3">
              <label class="form-label" for="rating">Điểm (1–10)</label>
              <input class="form-control" id="rating" type="number" min="1" max="10" step="1">
            </div>
            <div class="mb-3">
              <label class="form-label" for="comment">Bình luận</label>
              <textarea class="form-control" id="comment" rows="4" maxlength="1000"></textarea>
            </div>
            <button class="btn btn-primary" type="button" disabled>Lưu đánh giá</button>
            <p class="form-text mb-0" id="review-preview">Biểu mẫu minh họa, chưa hỗ trợ lưu đánh giá.</p>
          </form>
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

  <?php require __DIR__ . '/../app/components/message.php'; ?>
  <?php require __DIR__ . '/../app/components/bootstrap-scripts.php'; ?>
</body>
</html>
