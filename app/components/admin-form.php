<section class="card shadow-sm">
  <form class="card-body p-4" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e(authToken()) ?>">
    <h2 class="h5 fw-bold mb-4"><?= $formTitle ?></h2>
    <div class="row g-3">
      <?php foreach ($fields as $field) require __DIR__ . '/admin-field.php'; ?>
    </div>
    <div class="d-flex flex-wrap gap-2 border-top pt-3 mt-4">
      <button class="btn btn-primary" type="submit"><i class="bi bi-check-lg me-1"></i><?= $submitLabel ?></button>
      <a class="btn btn-outline-secondary" href="index.php">Hủy</a>
    </div>
  </form>
</section>
