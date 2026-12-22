<?php
$pageTitle = 'Khám phá kho sách — Thư Viện Sách';
$activePage = 'books';
$breadcrumbTitle = 'Sách';
$basePath = '';
$modalId = 'demoModal';

// Sample data only; replace with database results when the backend is ready.
$books = [
    [
        'title' => 'How to Win Friends and Influence People',
        'author' => 'Dale Carnegie',
        'category' => 'Kỹ năng',
        'publisher' => 'Pocket Books',
        'description' => 'Những nguyên tắc giao tiếp và xây dựng quan hệ.',
        'available' => 6,
        'total' => 8,
    ],
];
?>
<!doctype html>
<html lang="vi">
<?php require __DIR__ . '/app/components/head.php'; ?>
<body class="bg-body-tertiary min-vh-100 d-flex flex-column">
  <?php require __DIR__ . '/app/components/navbar.php'; ?>

  <main class="container flex-grow-1 pb-5">
    <?php require __DIR__ . '/app/components/breadcrumb.php'; ?>

    <section class="mb-4">
      <h1 class="h2 fw-bold mb-2">Khám phá kho sách</h1>
      <p class="text-body-secondary mb-0">Tìm kiếm và đăng ký mượn sách trong thư viện.</p>
    </section>

    <section class="bg-primary-subtle border border-primary-subtle rounded-3 p-4 mb-4" aria-label="Tổng quan thư viện">
      <div class="row g-4 align-items-center">
        <div class="col-lg-6 d-flex align-items-center gap-3">
          <span class="bg-white text-primary rounded-3 p-3 flex-shrink-0"><i class="bi bi-book fs-3" aria-hidden="true"></i></span>
          <div>
            <h2 class="h6 fw-bold text-primary-emphasis mb-1">Tri thức luôn ở quanh bạn</h2>
            <p class="small text-body-secondary mb-0">Tra cứu nhanh theo tên sách, tác giả hoặc thể loại.</p>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="row row-cols-3 g-0 text-center">
            <div class="col border-start border-primary-subtle px-2">
              <strong class="d-block fs-3 text-primary-emphasis"><?= count($books) ?></strong>
              <span class="small text-body-secondary">Đầu sách</span>
            </div>
            <div class="col border-start border-primary-subtle px-2">
              <strong class="d-block fs-3 text-primary-emphasis"><?= array_sum(array_column($books, 'total')) ?></strong>
              <span class="small text-body-secondary">Tổng số bản</span>
            </div>
            <div class="col border-start border-primary-subtle px-2">
              <strong class="d-block fs-3 text-primary-emphasis"><?= array_sum(array_column($books, 'available')) ?></strong>
              <span class="small text-body-secondary">Bản sẵn có</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="card shadow-sm rounded-3 p-3 mb-4" aria-label="Tìm kiếm và bộ lọc">
      <div class="row g-3 align-items-center">
        <div class="col-12 col-lg-6">
          <label class="visually-hidden" for="search">Tìm kiếm sách</label>
          <div class="input-group">
            <span class="input-group-text bg-body-tertiary border-end-0 text-body-secondary"><i class="bi bi-search" aria-hidden="true"></i></span>
            <input id="search" type="search" class="form-control bg-body-tertiary border-start-0" placeholder="Tìm theo tên sách hoặc tác giả..." autocomplete="off">
          </div>
        </div>
        <div class="col-12 col-md-7 col-lg-3">
          <label class="visually-hidden" for="category">Thể loại</label>
          <select id="category" class="form-select">
            <option value="">Tất cả thể loại</option>
            <option>Kỹ năng</option>
            <option>Tiểu thuyết</option>
            <option>Lập trình</option>
            <option>Phát triển bản thân</option>
            <option>Kinh doanh</option>
            <option>Khoa học</option>
            <option>Lịch sử</option>
          </select>
        </div>
        <div class="col-12 col-md-5 col-lg-3">
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" role="switch" id="available" type="checkbox">
            <label class="form-check-label small" for="available">Chỉ hiện sách còn bản</label>
          </div>
        </div>
      </div>
    </section>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <p class="small text-body-secondary mb-0" role="status">Tìm thấy <strong id="count" class="text-body"><?= count($books) ?> cuốn sách</strong></p>
      <div class="d-flex align-items-center gap-2">
        <span class="small text-body-secondary">Hiển thị</span>
        <div class="btn-group" role="group" aria-label="Chế độ hiển thị">
          <button id="gridBtn" class="btn btn-sm btn-outline-primary active" type="button" aria-label="Dạng lưới" aria-pressed="true"><i class="bi bi-grid"></i></button>
          <button id="listBtn" class="btn btn-sm btn-outline-primary" type="button" aria-label="Dạng danh sách" aria-pressed="false"><i class="bi bi-list-ul"></i></button>
        </div>
      </div>
    </div>

    <div id="books" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
      <?php foreach ($books as $book): ?>
        <?php require __DIR__ . '/app/components/book-card.php'; ?>
      <?php endforeach; ?>
    </div>

    <div id="empty" class="text-center py-5 d-none">
      <i class="bi bi-search display-5 text-secondary" aria-hidden="true"></i>
      <h2 class="h5 mt-3">Không tìm thấy sách phù hợp</h2>
      <p class="text-body-secondary">Thử từ khóa hoặc thể loại khác.</p>
    </div>
  </main>

  <?php require __DIR__ . '/app/components/footer.php'; ?>

  <?php
  $modalTitle = 'Bản xem trước giao diện';
  $modalMessage = 'Chức năng mượn sách chưa được kết nối với hệ thống. Đây là trang HTML mẫu.';
  require __DIR__ . '/app/components/message.php';
  ?>

  <?php require __DIR__ . '/app/components/bootstrap-scripts.php'; ?>
  <script src="public/js/books.js"></script>
</body>
</html>
