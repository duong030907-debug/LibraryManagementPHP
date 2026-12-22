<?php
// Expects a catalog row from Books::all().
$title = htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8');
$author = htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8');
$categoryNames = htmlspecialchars(implode(', ', array_column($book['categories'], 'name')), ENT_QUOTES, 'UTF-8');
$publication = htmlspecialchars(implode(' · ', array_filter([
    $book['publisher'] ?? '',
    $book['publish_year'] ?? '',
    empty($book['has_cover']) ? ($book['cover_type'] ?? '') : '',
])), ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars($book['description'] ?? '', ENT_QUOTES, 'UTF-8');
$availableCopies = (int) $book['available'];
$totalCopies = (int) $book['total'];
$coverUrl = bookCoverUrl($book, $basePath);
?>
<article class="col" data-book="<?= (int) $book['id'] ?>" data-available="<?= $availableCopies ?>" data-search="<?= $title ?> <?= $author ?> <?= $categoryNames ?>">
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
          <span class="badge bg-primary-subtle text-primary-emphasis"><?= htmlspecialchars($bookCategory['name'], ENT_QUOTES, 'UTF-8') ?></span>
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
