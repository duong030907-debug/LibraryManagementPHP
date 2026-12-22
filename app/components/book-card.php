<?php
// Expects $book: id, title, author, category, publisher, description, available, total.
$title = htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8');
$author = htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8');
$categoryName = htmlspecialchars($book['category'] ?? '', ENT_QUOTES, 'UTF-8');
$publisher = htmlspecialchars($book['publisher'] ?? '', ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars($book['description'] ?? '', ENT_QUOTES, 'UTF-8');
$availableCopies = (int) $book['available'];
$totalCopies = (int) $book['total'];
?>
<article class="col" data-book data-category="<?= $categoryName ?>" data-available="<?= $availableCopies ?>" data-search="<?= $title ?> <?= $author ?> <?= $categoryName ?>">
  <div class="card h-100 shadow-sm rounded-3 overflow-hidden" data-card>
    <div class="bg-dark text-warning py-5 px-3 text-center flex-shrink-0" data-cover>
      <div class="ratio ratio-1x1">
        <div class="d-flex flex-column align-items-center justify-content-center">
          <p class="small text-uppercase mb-3" data-cover-meta><?= $author ?></p>
          <p class="fs-4 fw-semibold lh-sm mb-2" data-cover-title><?= $title ?></p>
          <p class="small text-uppercase mb-0" data-cover-meta><?= $categoryName ?></p>
          <p class="small mb-0 mt-3" data-cover-meta><?= $publisher ?></p>
        </div>
      </div>
    </div>
    <div class="card-body p-3 p-xl-4 d-flex flex-column">
      <div class="mb-2"><span class="badge bg-primary-subtle text-primary-emphasis"><?= $categoryName ?></span></div>
      <h2 class="h6 fw-bold card-title"><?= $title ?></h2>
      <p class="small text-body-secondary mb-3"><i class="bi bi-person me-1" aria-hidden="true"></i><?= $author ?></p>
      <p class="card-text small text-body-secondary mb-3"><?= $description ?></p>
      <div class="border-top pt-3 mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="small <?= $availableCopies > 0 ? 'text-success' : 'text-danger' ?>"><i class="bi bi-circle-fill me-1" aria-hidden="true"></i><?= $availableCopies > 0 ? "Còn $availableCopies/$totalCopies bản" : "Hết sách" ?></span>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-sm btn-outline-secondary" href="book/detail.php?id=<?= (int) $book['id'] ?>">Chi tiết</a>
          <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#<?= htmlspecialchars($modalId, ENT_QUOTES, 'UTF-8') ?>"<?= $availableCopies <= 0 ? ' disabled' : '' ?>><i class="bi bi-bookmark-plus me-1" aria-hidden="true"></i>Mượn sách</button>
        </div>
      </div>
    </div>
  </div>
</article>
