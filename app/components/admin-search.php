<div class="card shadow-sm mb-3">
  <form method="get" class="card-body d-flex flex-wrap align-items-center gap-2" role="search">
    <?php foreach ($searchFilters ?? [] as $key => $value): ?>
      <input type="hidden" name="<?= e($key) ?>" value="<?= e($value) ?>">
    <?php endforeach; ?>
    <div class="input-group flex-grow-1 w-auto">
      <span class="input-group-text bg-body-tertiary"><i class="bi bi-search" aria-hidden="true"></i></span>
      <input class="form-control" type="search" name="q" value="<?= e($query) ?>" placeholder="<?= e($searchPlaceholder) ?>" aria-label="Tìm kiếm">
    </div>
    <button class="btn btn-outline-primary" type="submit">Tìm kiếm</button>
  </form>
</div>
