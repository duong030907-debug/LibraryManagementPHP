<!doctype html>
<html lang="vi">
<?php require __DIR__ . '/head.php'; ?>
<body class="bg-body-tertiary min-vh-100 d-flex flex-column">
  <main class="container flex-grow-1 d-flex flex-column py-4">
    <a class="d-inline-flex align-items-center gap-2 text-body-secondary text-decoration-none align-self-start mb-3" href="../index.php">
      <i class="bi bi-arrow-left" aria-hidden="true"></i> Quay về trang chủ
    </a>
    <div class="row justify-content-center align-items-center flex-grow-1 py-3">
      <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
        <section class="card shadow-sm rounded-4" aria-labelledby="auth-title">
          <div class="card-body p-4">
            <a class="d-flex justify-content-center align-items-center gap-2 fs-5 fw-bold text-primary-emphasis text-decoration-none mb-4" href="../index.php">
              <span class="bg-primary text-white rounded-3 p-2"><i class="bi bi-book-half fs-5" aria-hidden="true"></i></span>
              Thư Viện Sách
            </a>
            <h1 class="h4 fw-bold text-center mb-2" id="auth-title"><?= $isRegister ? 'Bắt đầu hành trình tri thức' : 'Chào mừng trở lại' ?></h1>
            <p class="small text-center text-body-secondary mb-4"><?= $isRegister ? 'Tạo tài khoản mới và khám phá thư viện.' : 'Đăng nhập để sử dụng các chức năng của thư viện.' ?></p>

            <?php if ($success !== ''): ?>
              <div class="alert alert-success alert-dismissible fade show small" role="status">
                <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Đóng"></button>
              </div>
            <?php endif; ?>
            <?php if ($error !== ''): ?>
              <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Đóng"></button>
              </div>
            <?php endif; ?>
            <form action="<?= $isRegister ? 'register.php' : 'login.php' ?>" method="post">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(authToken(), ENT_QUOTES, 'UTF-8') ?>">
              <?php if ($isRegister): ?>
                <div class="mb-3">
                  <label class="form-label small fw-semibold" for="fullName">Họ và tên</label>
                  <input class="form-control" type="text" id="fullName" name="fullName" required maxlength="255" placeholder="Nguyễn Văn A" autocomplete="name" autofocus value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>">
                </div>
              <?php endif; ?>
              <div class="mb-3">
                <label class="form-label small fw-semibold" for="username">Tên đăng nhập</label>
                <input class="form-control" type="text" id="username" name="username" required <?= $isRegister ? 'minlength="3" maxlength="50"' : 'maxlength="191" autofocus' ?> placeholder="<?= $isRegister ? 'Nhập tên đăng nhập (tối thiểu 3 ký tự)' : 'Nhập tên đăng nhập' ?>" autocomplete="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>">
              </div>
              <?php if ($isRegister): ?>
                <div class="mb-3">
                  <label class="form-label small fw-semibold" for="email">Email <span class="fw-normal text-body-secondary">(không bắt buộc)</span></label>
                  <input class="form-control" type="email" id="email" name="email" maxlength="255" placeholder="you@example.com" autocomplete="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
                </div>
              <?php endif; ?>
              <div class="mb-4">
                <label class="form-label small fw-semibold" for="password">Mật khẩu</label>
                <input class="form-control" type="password" id="password" name="password" required <?= $isRegister ? 'minlength="6"' : '' ?> placeholder="<?= $isRegister ? 'Nhập mật khẩu (tối thiểu 6 ký tự)' : 'Nhập mật khẩu' ?>" autocomplete="<?= $isRegister ? 'new-password' : 'current-password' ?>">
              </div>
              <button class="btn btn-primary w-100 py-2" type="submit">
                <?= $isRegister ? 'Đăng ký' : 'Đăng nhập' ?> <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
              </button>
            </form>
            <p class="small text-center border-top pt-3 mt-4 mb-3">
              <?php if ($isRegister): ?>
                Đã có tài khoản? <a class="fw-semibold text-decoration-none" href="login.php">Đăng nhập</a>
              <?php else: ?>
                Chưa có tài khoản? <a class="fw-semibold text-decoration-none" href="register.php">Đăng ký ngay</a>
              <?php endif; ?>
            </p>
            <div class="small text-center text-body-secondary">
              <i class="bi bi-shield-check me-1" aria-hidden="true"></i> Thư Viện Sách · Kết nối tri thức
            </div>
          </div>
        </section>
      </div>
    </div>
  </main>
  <?php require __DIR__ . '/footer.php'; ?>
  <?php require __DIR__ . '/bootstrap-scripts.php'; ?>
</body>
</html>
