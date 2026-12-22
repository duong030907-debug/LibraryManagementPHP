<?php
$adminLinks = [
    'reports' => ['reports.php', 'graph-up-arrow', 'Thống kê & Báo cáo'],
    'books' => ['books/index.php', 'journals', 'Kho sách'],
    'borrowing' => ['borrowing/index.php', 'arrow-left-right', 'Mượn và trả'],
    'users' => ['users/index.php', 'people', 'Người dùng'],
    'documents' => ['documents/index.php', 'file-earmark-text', 'Tài liệu số'],
    'feedback' => ['feedback/index.php', 'chat-dots', 'Phản hồi'],
    'reviews' => ['reviews/index.php', 'chat-left-text', 'Bình luận'],
];
?>
<nav class="nav nav-pills flex-column gap-1" aria-label="Điều hướng quản trị">
  <?php foreach ($adminLinks as $key => [$path, $icon, $label]): ?>
    <a class="nav-link d-flex align-items-center gap-3 <?= $activeAdminPage === $key ? 'active' : 'text-body' ?>"
       href="<?= $basePath ?>admin/<?= $path ?>"<?= $activeAdminPage === $key ? ' aria-current="page"' : '' ?>>
      <i class="bi bi-<?= $icon ?>" aria-hidden="true"></i>
      <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
    </a>
  <?php endforeach; ?>
</nav>
