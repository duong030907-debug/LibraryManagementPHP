<?php
require_once __DIR__ . '/app/page.php';
$currentUser = authCurrentUser();

require_once __DIR__ . '/app/models/Books.php';
require_once __DIR__ . '/app/models/Categories.php';

$pageTitle = 'Khám phá kho sách — Thư Viện Sách';
$activePage = 'books';
$breadcrumbTitle = 'Sách';
$basePath = '';

$bookModel = new Books();
$categories = (new Categories())->all();

$query = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$categoryId = max(0, filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0);
$availableOnly = ($_GET['available'] ?? '') === '1';
$paginationParams = array_filter([
    'q' => $query,
    'category' => $categoryId ?: '',
    'available' => $availableOnly ? '1' : '',
], static fn ($value) => $value !== '');
$pageLimit = 12;
$totalBooks = $bookModel->count($query, $categoryId, $availableOnly);
$totalPages = (int) ceil($totalBooks / $pageLimit);
$page = max(1, min($totalPages, filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1));
$books = $bookModel->pagination($page, $pageLimit, $query, $categoryId, $availableOnly);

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

    <form method="get" role="search" class="card shadow-sm rounded-3 p-3 mb-4" aria-label="Tìm kiếm và bộ lọc">
      <div class="row g-3 align-items-center">
        <div class="col-12 col-lg-6">
          <label class="visually-hidden" for="search">Tìm kiếm sách</label>
          <div class="input-group">
            <span class="input-group-text bg-body-tertiary border-end-0 text-body-secondary"><i class="bi bi-search" aria-hidden="true"></i></span>
            <input id="search" name="q" type="search" value="<?= e($query) ?>" class="form-control bg-body-tertiary border-start-0" placeholder="Tìm theo tên sách, tác giả hoặc thể loại..." autocomplete="off">
            <button class="btn btn-outline-primary" type="submit">Tìm kiếm</button>
          </div>
        </div>
        <div class="col-12 col-md-7 col-lg-3">
          <label class="visually-hidden" for="category">Thể loại</label>
          <select id="category" name="category" class="form-select">
            <option value="">Tất cả thể loại</option>
            <?php foreach ($categories as $category): ?>
              <?php $name = htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?>
              <option value="<?= (int) $category['id'] ?>"<?= (int) $category['id'] === $categoryId ? ' selected' : '' ?>><?= $name ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12 col-md-5 col-lg-3">
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" role="switch" id="available" name="available" value="1" type="checkbox"<?= $availableOnly ? ' checked' : '' ?>>
            <label class="form-check-label small" for="available">Chỉ hiện sách còn bản</label>
          </div>
        </div>
      </div>
    </form>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <p class="small text-body-secondary mb-0" role="status">Tìm thấy <strong class="text-body"><?= $totalBooks ?> cuốn sách</strong></p>
      <div class="d-flex align-items-center gap-2">
        <span class="small text-body-secondary">Hiển thị</span>
        <div class="btn-group" role="group" aria-label="Chế độ hiển thị">
          <button id="gridBtn" class="btn btn-sm btn-outline-primary active" type="button" aria-label="Dạng lưới" aria-pressed="true"><i class="bi bi-grid"></i></button>
          <button id="listBtn" class="btn btn-sm btn-outline-primary" type="button" aria-label="Dạng danh sách" aria-pressed="false"><i class="bi bi-list-ul"></i></button>
        </div>
      </div>
    </div>

    <div id="books">
      <section class="mb-4" aria-label="Danh sách sách">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" data-book-grid>
          <?php foreach ($books as $book): ?>
            <?php
            $title = e($book['title']);
            $author = e($book['author']);
            $publication = e(implode(' · ', array_filter([
                $book['publisher'] ?? '',
                $book['publish_year'] ?? '',
                empty($book['has_cover']) ? ($book['cover_type'] ?? '') : '',
            ])));
            $description = e($book['description'] ?? '');
            $availableCopies = (int) $book['available'];
            $totalCopies = (int) $book['total'];
            $coverUrl = bookCoverUrl($book, $basePath);
            ?>
            <article class="col" data-book="<?= (int) $book['id'] ?>">
              <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
                <div class="bg-dark text-warning py-5 px-3 text-center flex-shrink-0" data-cover>
                  <div class="ratio ratio-1x1">
                    <?php if ($coverUrl): ?>
                      <img src="<?= e($coverUrl) ?>" class="object-fit-contain" alt="Bìa <?= $title ?>" loading="lazy">
                    <?php else: ?>
                      <div class="d-flex flex-column align-items-center justify-content-center">
                        <p class="small text-uppercase mb-3" data-cover-meta><?= $author ?></p>
                        <p class="fs-4 fw-semibold lh-sm text-break mb-0" data-cover-title><?= $title ?></p>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="card-body p-3 p-xl-4 d-flex flex-column">
                  <div class="mb-2 d-flex flex-wrap gap-1">
                    <?php foreach ($book['categories'] as $bookCategory): ?>
                      <span class="badge bg-primary-subtle text-primary-emphasis"><?= e($bookCategory['name']) ?></span>
                    <?php endforeach; ?>
                    <?php if (!$book['categories']): ?>
                      <span class="badge bg-primary-subtle text-primary-emphasis">Chưa phân loại</span>
                    <?php endif; ?>
                  </div>
                  <h3 class="h6 fw-bold card-title text-break"><?= $title ?></h3>
                  <p class="small text-body-secondary mb-2"><i class="bi bi-person me-1" aria-hidden="true"></i><?= $author ?></p>
                  <?php if ($publication !== ''): ?>
                    <p class="small text-body-secondary mb-2"><?= $publication ?></p>
                  <?php endif; ?>
                  <?php if ($description !== ''): ?>
                    <p class="card-text small text-body-secondary mb-3"><?= $description ?></p>
                  <?php endif; ?>
                  <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="small <?= $availableCopies > 0 ? 'text-success' : 'text-danger' ?>"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i><?= $availableCopies > 0 ? "Còn $availableCopies/$totalCopies bản" : "Hết sách" ?></span>
                    <div class="d-flex flex-wrap gap-2">
                      <a class="btn btn-sm btn-outline-secondary" href="book/detail.php?id=<?= (int) $book['id'] ?>">Chi tiết</a>
                      <?php if ($availableCopies > 0): ?>
                        <a class="btn btn-sm btn-outline-primary" href="<?= $currentUser ? 'book/detail.php?id=' . (int) $book['id'] . '&amp;borrow=1' : 'auth/login.php' ?>"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</a>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    </div>

    <div id="empty" class="text-center py-5<?= $books ? ' d-none' : '' ?>">
      <i class="bi bi-search display-5 text-secondary" aria-hidden="true"></i>
      <h2 class="h5 mt-3">Không tìm thấy sách phù hợp</h2>
      <p class="text-body-secondary">Thử từ khóa hoặc thể loại khác.</p>
    </div>
  </main>



  <?php if ($totalPages > 1): ?>
    <?php $pageUrl = static fn (int $number): string =>
        '?' . http_build_query(['page' => $number] + $paginationParams); ?>
    <nav aria-label="Phân trang danh sách sách">
      <ul class="pagination flex-wrap justify-content-center">
        <?php if ($page > 1): ?>
          <li class="page-item"><a class="page-link" href="<?= e($pageUrl($page - 1)) ?>">Trước</a></li>
        <?php else: ?>
          <li class="page-item disabled"><span class="page-link" aria-disabled="true">Trước</span></li>
        <?php endif; ?>

        <?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++): ?>
          <?php if ($pageNumber === $page): ?>
            <li class="page-item active"><span class="page-link" aria-current="page"><?= $pageNumber ?></span></li>
          <?php else: ?>
            <li class="page-item"><a class="page-link" href="<?= e($pageUrl($pageNumber)) ?>"><?= $pageNumber ?></a></li>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
          <li class="page-item"><a class="page-link" href="<?= e($pageUrl($page + 1)) ?>">Sau</a></li>
        <?php else: ?>
          <li class="page-item disabled"><span class="page-link" aria-disabled="true">Sau</span></li>
        <?php endif; ?>
      </ul>
    </nav>
  <?php endif; ?>

  <?php require __DIR__ . '/app/components/footer.php'; ?>

  <?php require __DIR__ . '/app/components/bootstrap-scripts.php'; ?>
  <script src="public/js/books.js"></script>
</body>
</html>
