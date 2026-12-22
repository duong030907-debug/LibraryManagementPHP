<?php
$pageTitle = 'Quản lý bình luận';
$pageDescription = 'Xem, tìm kiếm và kiểm duyệt bình luận, đánh giá sách.';
$basePath = '../../';
$activeAdminPage = 'reviews';
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/Reviews.php';
$currentUser = requireStaff($basePath);
$flaggedOnly = queryText('profanity') === '1';
$query = queryText('q');
$model = new Reviews();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireFormToken($basePath, $currentUser);
    $model->remove((int) authPost('book_id'), (int) authPost('user_id'));
    adminNotice('Đã xóa bình luận.', 'index.php?' . http_build_query(['q' => $query, 'profanity' => (int) $flaggedOnly]));
}
$reviews = $model->search($query);
$flaggedCount = 0;
foreach ($reviews as &$review) {
    $review['flagged'] = (bool) preg_match('/(?<![\p{L}\p{N}])(?:địt|đụ|đéo|lồn|cặc|đm|dmm|fuck|shit|bitch)(?![\p{L}\p{N}])/iu', $review['comment']);
    $flaggedCount += (int) $review['flagged'];
}
unset($review);
$visibleReviews = $flaggedOnly ? array_filter($reviews, static fn ($review) => $review['flagged']) : $reviews;
require __DIR__ . '/../../app/components/admin-start.php';
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h2 class="h5 mb-1">Bình luận và đánh giá</h2>
    <p class="small text-body-secondary mb-0"><?= count($reviews) ?> bình luận · <?= $flaggedCount ?> chứa từ tục · <?= count($visibleReviews) ?> kết quả</p>
  </div>
  <a class="btn btn-<?= $flaggedOnly ? 'primary' : 'outline-primary' ?>" href="?q=<?= rawurlencode($query) ?>&amp;profanity=<?= (int) !$flaggedOnly ?>"><i class="bi bi-funnel me-1"></i><?= $flaggedOnly ? 'Bỏ lọc từ tục' : 'Lọc từ tục (' . $flaggedCount . ')' ?></a>
</div>
<?php $searchPlaceholder = 'Tìm nội dung, người viết, tên sách...'; $searchFilters = ['profanity' => (int) $flaggedOnly];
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
        <?php foreach ($visibleReviews as $review): ?>
          <tr>
            <td class="fw-semibold"><?= e($review['title']) ?></td>
            <td><?= e($review['reviewer_name']) ?></td>
            <td class="text-break"><?= e($review['comment']) ?><?php if ($review['flagged']): ?><div><span class="badge text-bg-danger">Chứa từ tục</span></div><?php endif; ?></td>
            <td class="text-nowrap"><i class="bi bi-star-fill text-warning me-1"></i><?= (int) $review['rating'] ?>/10</td>
            <td class="text-nowrap"><?= displayDate($review['review_date']) ?></td>
            <td><?php $actionFields = ['book_id' => $review['book_id'], 'user_id' => $review['user_id']];
            $actionLabel = 'Xóa'; $actionStyle = 'danger'; $confirmAction = true;
            require __DIR__ . '/../../app/components/admin-action.php'; ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$visibleReviews): ?><tr><td colspan="6" class="text-center text-body-secondary py-4">Không tìm thấy bình luận.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>
