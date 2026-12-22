<?php
$pageTitle = 'Quản lý bình luận';
$pageDescription = 'Xem, tìm kiếm và kiểm duyệt bình luận, đánh giá sách.';
$basePath = '../../';
$activeAdminPage = 'reviews';
$flaggedOnly = ($_GET['profanity'] ?? '') === '1';
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h2 class="h5 mb-1">Bình luận và đánh giá</h2>
    <p class="small text-body-secondary mb-0">3 bình luận · 1 chứa từ tục · <?= $flaggedOnly ? '1' : '3' ?> kết quả mẫu</p>
  </div>
  <a class="btn btn-<?= $flaggedOnly ? 'primary' : 'outline-primary' ?>" href="index.php<?= $flaggedOnly ? '' : '?profanity=1' ?>"><i class="bi bi-funnel me-1"></i><?= $flaggedOnly ? 'Bỏ lọc từ tục' : 'Lọc từ tục (1)' ?></a>
</div>
<?php $searchPlaceholder = 'Tìm nội dung, người viết, tên sách...';
require __DIR__ . '/../../app/components/admin-search.php'; ?>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Sách</th>
          <th>Người viết</th>
          <th>Bình luận</th>
          <th>Điểm</th>
          <th>Ngày gửi</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ([['Effective Java', 'Nguyễn Minh Anh', 'Sách giải thích rất dễ hiểu.', 9, '2026-12-02', false], ['Clean Code', 'Lê Thu Hà', 'Nội dung thiết thực, nhiều ví dụ hay.', 10, '2026-12-18', false], ['Effective Java', 'Trần Hoàng Nam', 'Nội dung mẫu có từ không phù hợp: ***.', 3, '2026-12-12', true]] as [$book, $author, $comment, $rating, $date, $flagged]): if ($flaggedOnly && !$flagged) continue; ?>
          <tr>
            <td class="fw-semibold"><?= $book ?></td>
            <td><?= $author ?></td>
            <td><?= $comment ?><?php if ($flagged): ?><div><span class="badge text-bg-danger">Chứa từ tục</span></div><?php endif; ?></td>
            <td class="text-nowrap"><i class="bi bi-star-fill text-warning me-1"></i><?= $rating ?>/10</td>
            <td class="text-nowrap"><?= $date ?></td>
            <td><button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#adminDemoModal" aria-label="Xóa bình luận"><i class="bi bi-trash"></i></button></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>