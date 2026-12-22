<div class="card shadow-sm mb-3">
  <div class="card-body d-flex flex-wrap align-items-center gap-2" role="search">
    <div class="input-group flex-grow-1 w-auto">
      <span class="input-group-text bg-body-tertiary"><i class="bi bi-search" aria-hidden="true"></i></span>
      <input class="form-control" type="search" placeholder="<?= htmlspecialchars($searchPlaceholder, ENT_QUOTES, 'UTF-8') ?>" aria-label="Tìm kiếm">
    </div>
    <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#adminDemoModal">Tìm kiếm</button>
  </div>
</div>
