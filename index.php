<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Khám phá kho sách — Thư Viện Sách</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary min-vh-100 d-flex flex-column">
  <header class="bg-white border-bottom">
    <nav class="navbar navbar-expand-md container py-3" aria-label="Điều hướng chính">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary-emphasis" href="index.php">
        <span class="bg-primary text-white rounded-3 p-2"><i class="bi bi-book-half fs-5" aria-hidden="true"></i></span>
        Thư Viện Sách
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Mở menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav gap-md-2 me-auto mb-3 mb-md-0">
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php"><i class="bi bi-journals me-2" aria-hidden="true"></i>Sách</a></li>
          <li class="nav-item"><a class="nav-link" href="documents/index.php"><i class="bi bi-file-earmark-text me-2" aria-hidden="true"></i>Tài liệu số</a></li>
        </ul>
        <div class="d-flex gap-2">
          <a class="btn btn-outline-primary" href="auth/login.php">Đăng nhập</a>
          <a class="btn btn-primary" href="auth/register.php">Đăng ký</a>
        </div>
      </div>
    </nav>
  </header>

  <main class="container flex-grow-1 pb-5">
    <nav aria-label="breadcrumb" class="my-4">
      <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a class="text-body-secondary" href="index.php" aria-label="Trang chủ"><i class="bi bi-house-door"></i></a></li>
        <li class="breadcrumb-item active" aria-current="page">Sách</li>
      </ol>
    </nav>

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
              <strong class="d-block fs-3 text-primary-emphasis">14</strong>
              <span class="small text-body-secondary">Đầu sách</span>
            </div>
            <div class="col border-start border-primary-subtle px-2">
              <strong class="d-block fs-3 text-primary-emphasis">61</strong>
              <span class="small text-body-secondary">Tổng số bản</span>
            </div>
            <div class="col border-start border-primary-subtle px-2">
              <strong class="d-block fs-3 text-primary-emphasis">48</strong>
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
      <p class="small text-body-secondary mb-0" role="status">Tìm thấy <strong id="count" class="text-body">14 cuốn sách</strong></p>
      <div class="d-flex align-items-center gap-2">
        <span class="small text-body-secondary">Hiển thị</span>
        <div class="btn-group" role="group" aria-label="Chế độ hiển thị">
          <button id="gridBtn" class="btn btn-sm btn-outline-primary active" type="button" aria-label="Dạng lưới" aria-pressed="true"><i class="bi bi-grid"></i></button>
          <button id="listBtn" class="btn btn-sm btn-outline-primary" type="button" aria-label="Dạng danh sách" aria-pressed="false"><i class="bi bi-list-ul"></i></button>
        </div>
      </div>
    </div>

    <div id="books" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
      <article class="col" data-book data-category="Kỹ năng" data-available="6" data-search="How to Win Friends and Influence People Dale Carnegie Kỹ năng">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-dark text-warning py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Dale Carnegie</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>How to Win Friends and Influence People</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Kỹ năng</p>
                <p class="small mb-0 mt-3" data-cover-meta>Pocket Books</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-primary-subtle text-primary-emphasis">Kỹ năng</span></div>
            <h2 class="h6 fw-bold card-title">How to Win Friends and Influence People</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Dale Carnegie</p>
            <p class="card-text small text-body-secondary mb-3">Những nguyên tắc giao tiếp và xây dựng quan hệ.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 6/8 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Tiểu thuyết" data-available="6" data-search="Cho Tôi Xin Một Vé Đi Tuổi Thơ Nguyễn Nhật Ánh Tiểu thuyết">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-warning-subtle text-warning-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Nguyễn Nhật Ánh</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>Cho Tôi Xin Một Vé Đi Tuổi Thơ</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Tiểu thuyết</p>
                <p class="small mb-0 mt-3" data-cover-meta>NXB Trẻ</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-info-subtle text-info-emphasis">Tiểu thuyết</span></div>
            <h2 class="h6 fw-bold card-title">Cho Tôi Xin Một Vé Đi Tuổi Thơ</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Nguyễn Nhật Ánh</p>
            <p class="card-text small text-body-secondary mb-3">Câu chuyện tuổi thơ qua góc nhìn hồn nhiên.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 6/6 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Lập trình" data-available="3" data-search="Clean Code Robert C. Martin Lập trình">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-info-subtle text-info-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Robert C. Martin</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>Clean Code</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Lập trình</p>
                <p class="small mb-0 mt-3" data-cover-meta>Prentice Hall</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-warning-subtle text-warning-emphasis">Lập trình</span></div>
            <h2 class="h6 fw-bold card-title">Clean Code</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Robert C. Martin</p>
            <p class="card-text small text-body-secondary mb-3">Hướng dẫn viết mã rõ ràng và dễ bảo trì.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 3/4 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Tiểu thuyết" data-available="5" data-search="Nhà Giả Kim Paulo Coelho Tiểu thuyết">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-danger-subtle text-danger-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Paulo Coelho</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>Nhà Giả Kim</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Tiểu thuyết</p>
                <p class="small mb-0 mt-3" data-cover-meta>NXB Hội Nhà Văn</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-primary-subtle text-primary-emphasis">Tiểu thuyết</span></div>
            <h2 class="h6 fw-bold card-title">Nhà Giả Kim</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Paulo Coelho</p>
            <p class="card-text small text-body-secondary mb-3">Hành trình theo đuổi ước mơ và vận mệnh.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 5/6 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Phát triển bản thân" data-available="4" data-search="Atomic Habits James Clear Phát triển bản thân">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-success-subtle text-success-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>James Clear</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>Atomic Habits</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Phát triển bản thân</p>
                <p class="small mb-0 mt-3" data-cover-meta>Avery</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-info-subtle text-info-emphasis">Phát triển bản thân</span></div>
            <h2 class="h6 fw-bold card-title">Atomic Habits</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>James Clear</p>
            <p class="card-text small text-body-secondary mb-3">Những thay đổi nhỏ tạo nên kết quả lớn.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 4/5 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Kỹ năng" data-available="4" data-search="Đắc Nhân Tâm Dale Carnegie Kỹ năng">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-warning-subtle text-warning-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Dale Carnegie</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>Đắc Nhân Tâm</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Kỹ năng</p>
                <p class="small mb-0 mt-3" data-cover-meta>NXB Tổng Hợp</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-warning-subtle text-warning-emphasis">Kỹ năng</span></div>
            <h2 class="h6 fw-bold card-title">Đắc Nhân Tâm</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Dale Carnegie</p>
            <p class="card-text small text-body-secondary mb-3">Nghệ thuật ứng xử và kết nối với mọi người.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 4/5 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Kinh doanh" data-available="3" data-search="The Lean Startup Eric Ries Kinh doanh">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-info-subtle text-info-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Eric Ries</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>The Lean Startup</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Kinh doanh</p>
                <p class="small mb-0 mt-3" data-cover-meta>Crown Business</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-primary-subtle text-primary-emphasis">Kinh doanh</span></div>
            <h2 class="h6 fw-bold card-title">The Lean Startup</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Eric Ries</p>
            <p class="card-text small text-body-secondary mb-3">Phương pháp xây dựng và phát triển sản phẩm.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 3/4 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Tiểu thuyết" data-available="3" data-search="Tôi Thấy Hoa Vàng Trên Cỏ Xanh Nguyễn Nhật Ánh Tiểu thuyết">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-primary-subtle text-primary-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Nguyễn Nhật Ánh</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>Tôi Thấy Hoa Vàng Trên Cỏ Xanh</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Tiểu thuyết</p>
                <p class="small mb-0 mt-3" data-cover-meta>NXB Trẻ</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-info-subtle text-info-emphasis">Tiểu thuyết</span></div>
            <h2 class="h6 fw-bold card-title">Tôi Thấy Hoa Vàng Trên Cỏ Xanh</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Nguyễn Nhật Ánh</p>
            <p class="card-text small text-body-secondary mb-3">Những ký ức tuổi thơ đầy cảm xúc.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 3/4 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Lập trình" data-available="2" data-search="The Pragmatic Programmer Andrew Hunt, David Thomas Lập trình">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-secondary-subtle text-secondary-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Andrew Hunt, David Thomas</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>The Pragmatic Programmer</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Lập trình</p>
                <p class="small mb-0 mt-3" data-cover-meta>Addison-Wesley</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-warning-subtle text-warning-emphasis">Lập trình</span></div>
            <h2 class="h6 fw-bold card-title">The Pragmatic Programmer</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Andrew Hunt, David Thomas</p>
            <p class="card-text small text-body-secondary mb-3">Tư duy và kỹ năng của lập trình viên thực dụng.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 2/3 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Khoa học" data-available="3" data-search="A Brief History of Time Stephen Hawking Khoa học">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-primary-subtle text-primary-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Stephen Hawking</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>A Brief History of Time</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Khoa học</p>
                <p class="small mb-0 mt-3" data-cover-meta>Bantam Books</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-primary-subtle text-primary-emphasis">Khoa học</span></div>
            <h2 class="h6 fw-bold card-title">A Brief History of Time</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Stephen Hawking</p>
            <p class="card-text small text-body-secondary mb-3">Khám phá vũ trụ, không gian và thời gian.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 3/4 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Lịch sử" data-available="2" data-search="Sapiens: Lược Sử Loài Người Yuval Noah Harari Lịch sử">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-warning-subtle text-warning-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Yuval Noah Harari</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>Sapiens: Lược Sử Loài Người</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Lịch sử</p>
                <p class="small mb-0 mt-3" data-cover-meta>Harper</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-info-subtle text-info-emphasis">Lịch sử</span></div>
            <h2 class="h6 fw-bold card-title">Sapiens: Lược Sử Loài Người</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Yuval Noah Harari</p>
            <p class="card-text small text-body-secondary mb-3">Câu chuyện phát triển của nhân loại.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 2/3 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Kinh doanh" data-available="3" data-search="Rich Dad Poor Dad Robert T. Kiyosaki Kinh doanh">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-success-subtle text-success-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Robert T. Kiyosaki</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>Rich Dad Poor Dad</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Kinh doanh</p>
                <p class="small mb-0 mt-3" data-cover-meta>Plata Publishing</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-warning-subtle text-warning-emphasis">Kinh doanh</span></div>
            <h2 class="h6 fw-bold card-title">Rich Dad Poor Dad</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Robert T. Kiyosaki</p>
            <p class="card-text small text-body-secondary mb-3">Những bài học về tài chính cá nhân.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 3/4 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Phát triển bản thân" data-available="2" data-search="Deep Work Cal Newport Phát triển bản thân">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-primary-subtle text-primary-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Cal Newport</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>Deep Work</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Phát triển bản thân</p>
                <p class="small mb-0 mt-3" data-cover-meta>Grand Central Publishing</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-primary-subtle text-primary-emphasis">Phát triển bản thân</span></div>
            <h2 class="h6 fw-bold card-title">Deep Work</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Cal Newport</p>
            <p class="card-text small text-body-secondary mb-3">Rèn luyện khả năng tập trung sâu.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 2/3 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
      <article class="col" data-book data-category="Kỹ năng" data-available="2" data-search="The 7 Habits of Highly Effective People Stephen R. Covey Kỹ năng">
        <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
          <div class="bg-secondary-subtle text-secondary-emphasis py-5 px-3 text-center flex-shrink-0" data-cover>
            <div class="ratio ratio-1x1">
              <div class="d-flex flex-column align-items-center justify-content-center">
                <p class="small text-uppercase mb-3" data-cover-meta>Stephen R. Covey</p>
                <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title>The 7 Habits of Highly Effective People</p>
                <p class="small text-uppercase mb-0" data-cover-meta>Kỹ năng</p>
                <p class="small mb-0 mt-3" data-cover-meta>Free Press</p>
              </div>
            </div>
          </div>
          <div class="card-body p-3 p-xl-4 d-flex flex-column">
            <div class="mb-2"><span class="badge bg-info-subtle text-info-emphasis">Kỹ năng</span></div>
            <h2 class="h6 fw-bold card-title">The 7 Habits of Highly Effective People</h2>
            <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i>Stephen R. Covey</p>
            <p class="card-text small text-body-secondary mb-3">Bảy thói quen để phát triển hiệu quả bản thân.</p>
            <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="small text-success"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i>Còn 2/2 bản</span>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
            </div>
          </div>
        </div>
      </article>
    </div>

    <div id="empty" class="text-center py-5 d-none">
      <i class="bi bi-search display-5 text-secondary" aria-hidden="true"></i>
      <h2 class="h5 mt-3">Không tìm thấy sách phù hợp</h2>
      <p class="text-body-secondary">Thử từ khóa hoặc thể loại khác.</p>
    </div>
  </main>

  <div class="modal fade" id="demoModal" tabindex="-1" aria-labelledby="demoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h2 id="demoTitle" class="modal-title fs-5">Bản xem trước giao diện</h2>
          <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>
        <div class="modal-body">Chức năng mượn sách chưa được kết nối với hệ thống. Đây là trang HTML mẫu.</div>
        <div class="modal-footer">
          <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Đã hiểu</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const books = document.getElementById("books");
    const cards = [...books.querySelectorAll("[data-book]")];
    const search = document.getElementById("search");
    const category = document.getElementById("category");
    const available = document.getElementById("available");
    const gridBtn = document.getElementById("gridBtn");
    const listBtn = document.getElementById("listBtn");

    const normalize = text => text.normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/đ/g, "d").replace(/Đ/g, "D").toLowerCase();

    function filterBooks() {
      const query = normalize(search.value.trim());
      let count = 0;
      for (const card of cards) {
        const matches = normalize(card.dataset.search).includes(query)
          && (!category.value || card.dataset.category === category.value)
          && (!available.checked || Number(card.dataset.available) > 0);
        card.classList.toggle("d-none", !matches);
        if (matches) count++;
      }
      document.getElementById("count").textContent = count + " cuốn sách";
      document.getElementById("empty").classList.toggle("d-none", count !== 0);
    }

    function setView(list) {
      books.classList.toggle("row-cols-md-2", !list);
      books.classList.toggle("row-cols-lg-3", !list);
      books.classList.toggle("g-4", !list);
      books.classList.toggle("g-3", list);
      for (const item of cards) {
        item.querySelector("[data-card]").classList.toggle("flex-sm-row", list);
        const cover = item.querySelector("[data-cover]");
        cover.classList.toggle("col-sm-4", list);
        cover.classList.toggle("col-lg-3", list);
        cover.classList.toggle("py-5", !list);
        cover.classList.toggle("py-2", list);
        const title = cover.querySelector("[data-cover-title]");
        title.classList.toggle("fs-4", !list);
        title.classList.toggle("fs-6", list);
        for (const meta of cover.querySelectorAll("[data-cover-meta]")) {
          meta.classList.toggle("d-none", list);
        }
      }
      for (const [button, active] of [[gridBtn, !list], [listBtn, list]]) {
        button.classList.toggle("active", active);
        button.setAttribute("aria-pressed", String(active));
      }
    }

    search.addEventListener("input", filterBooks);
    category.addEventListener("change", filterBooks);
    available.addEventListener("change", filterBooks);
    gridBtn.addEventListener("click", () => setView(false));
    listBtn.addEventListener("click", () => setView(true));
  </script>
</body>
</html>
