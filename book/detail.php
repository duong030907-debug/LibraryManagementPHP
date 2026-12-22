<?php
$pageTitle = 'Chi tiết sách — Thư Viện Sách';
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

    <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
        <h1 class="h2 fw-bold mb-2">How to Win Friends and Influence People</h1>
        <p class="text-body-secondary mb-0">Dale Carnegie</p>
      </div>
      <a class="btn btn-outline-secondary" href="../index.php">Quay lại kho sách</a>
    </header>

    <section class="card shadow-sm overflow-hidden mb-4" aria-labelledby="book-info">
      <div class="row g-0">
        <div class="col-md-4 bg-dark text-warning d-flex align-items-center justify-content-center text-center p-5">
          <div>
            <p class="small text-uppercase mb-3">Dale Carnegie</p>
            <p class="fs-4 fw-semibold lh-sm mb-2">How to Win Friends and Influence People</p>
            <p class="small text-uppercase mb-0">Kỹ năng</p>
            <p class="small mt-3 mb-0">Pocket Books</p>
          </div>
        </div>
        <div class="col-md-8">
          <div class="card-body p-4">
            <span class="badge text-bg-primary mb-2">Kỹ năng</span>
            <h2 class="h4" id="book-info">Thông tin sách</h2>
            <dl class="row mb-3">
              <dt class="col-sm-5">ISBN-13</dt>
              <dd class="col-sm-7">Chưa xác minh</dd>
              <dt class="col-sm-5">Mã nội bộ</dt>
              <dd class="col-sm-7">#1</dd>
              <dt class="col-sm-5">Tác giả</dt>
              <dd class="col-sm-7">Dale Carnegie</dd>
              <dt class="col-sm-5">Nhà xuất bản</dt>
              <dd class="col-sm-7">Pocket Books</dd>
              <dt class="col-sm-5">Năm xuất bản</dt>
              <dd class="col-sm-7">Chưa cập nhật</dd>
              <dt class="col-sm-5">Số lượng</dt>
              <dd class="col-sm-7">6/8 bản còn sẵn</dd>
              <dt class="col-sm-5">Thời hạn mượn</dt>
              <dd class="col-sm-7">14 ngày</dd>
            </dl>
            <h3 class="h5">Mô tả</h3>
            <p>Những nguyên tắc giao tiếp và xây dựng quan hệ.</p>
            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#borrowPreview">
              <i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách
            </button>
          </div>
        </div>
      </div>
    </section>

    <section class="card shadow-sm p-4 mb-4">
      <h2 class="h4">Bình luận và đánh giá</h2>
      <p><strong>9/10</strong> · 1 lượt đánh giá</p>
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
      <article class="border-top pt-3">
        <p class="d-flex align-items-center gap-2 mb-1"><strong>Minh Anh</strong><span class="badge text-bg-primary">9/10</span></p>
        <p class="small text-body-secondary mb-2"><time datetime="2026-12-13">13/12/2026</time></p>
        <p class="mb-0">Sách dễ đọc, có nhiều ví dụ thực tế về giao tiếp.</p>
      </article>
    </section>
  </main>

  <footer class="bg-white border-top py-4">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <p class="fw-semibold mb-1"><i class="bi bi-book-half me-1" aria-hidden="true"></i>Thư Viện Sách</p>
        <p class="small text-body-secondary mb-0">Kết nối tri thức. Nuôi dưỡng tương lai.</p>
      </div>
      <p class="small text-body-secondary mb-0">Created by <strong>Ngô Đức Hải</strong> · 24211TT2856</p>
      <p class="small text-body-secondary mb-0">© 2026 Thư Viện Sách</p>
    </div>
  </footer>

  <?php require __DIR__ . '/../app/components/message.php'; ?>
  <?php require __DIR__ . '/../app/components/bootstrap-scripts.php'; ?>
</body>
</html>
