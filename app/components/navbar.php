<?php $navBase = htmlspecialchars($basePath ?? '', ENT_QUOTES, 'UTF-8'); ?>
<header class="bg-white border-bottom">
  <nav class="navbar navbar-expand-xl container py-3" aria-label="Điều hướng chính">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary-emphasis" href="<?= $navBase ?>index.php">
      <span class="bg-primary text-white rounded-3 p-2"><i class="bi bi-book-half fs-5" aria-hidden="true"></i></span>
      Thư Viện Sách
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Mở menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav gap-xl-2 me-auto mb-3 mb-xl-0">
        <li class="nav-item"><a class="nav-link<?= ($activePage ?? '') === 'books' ? ' active' : '' ?>"<?= ($activePage ?? '') === 'books' ? ' aria-current="page"' : '' ?> href="<?= $navBase ?>index.php"><i class="bi bi-journals me-2" aria-hidden="true"></i>Sách</a></li>
        <li class="nav-item"><a class="nav-link<?= ($activePage ?? '') === 'documents' ? ' active' : '' ?>"<?= ($activePage ?? '') === 'documents' ? ' aria-current="page"' : '' ?> href="<?= $navBase ?>documents/index.php"><i class="bi bi-file-earmark-text me-2" aria-hidden="true"></i>Tài liệu số</a></li>
        <?php if (!empty($currentUser)): ?>
          <?php foreach ([
              'active' => ['borrow/active.php', 'bi-bookmark-check', 'Đang mượn'],
              'history' => ['borrow/history.php', 'bi-clock-history', 'Lịch sử'],
              'feedback' => ['feedback/index.php', 'bi-chat-dots', 'Phản hồi'],
          ] as $navKey => [$navLink, $navIcon, $navLabel]): ?>
            <li class="nav-item"><a class="nav-link<?= ($activePage ?? '') === $navKey ? ' active' : '' ?>"<?= ($activePage ?? '') === $navKey ? ' aria-current="page"' : '' ?> href="<?= $navBase . $navLink ?>"><i class="bi <?= $navIcon ?> me-1" aria-hidden="true"></i><?= $navLabel ?></a></li>
          <?php endforeach; ?>
        <?php endif; ?>
        <?php if (!empty($currentUser) && authCanManage($currentUser)): ?>
          <li class="nav-item"><a class="nav-link" href="<?= $navBase ?>admin/index.php"><i class="bi bi-shield-check me-2" aria-hidden="true"></i>Quản trị</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <?php if (!empty($currentUser)): ?>
          <a class="btn btn-outline-secondary" href="<?= $navBase ?>auth/profile.php"><i class="bi bi-person-circle me-1" aria-hidden="true"></i><?= htmlspecialchars($currentUser['full_name'], ENT_QUOTES, 'UTF-8') ?></a>
          <?php require __DIR__ . '/logout-form.php'; ?>
        <?php else: ?>
          <a class="btn btn-outline-primary" href="<?= $navBase ?>auth/login.php">Đăng nhập</a>
          <a class="btn btn-primary" href="<?= $navBase ?>auth/register.php">Đăng ký</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
</header>

