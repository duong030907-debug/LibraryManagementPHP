<div class="modal fade" id="<?= htmlspecialchars($modalId, ENT_QUOTES, 'UTF-8') ?>" tabindex="-1" aria-labelledby="<?= htmlspecialchars($modalId, ENT_QUOTES, 'UTF-8') ?>Title" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 id="<?= htmlspecialchars($modalId, ENT_QUOTES, 'UTF-8') ?>Title" class="modal-title fs-5"><?= htmlspecialchars($modalTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body"><?= htmlspecialchars($modalMessage, ENT_QUOTES, 'UTF-8') ?></div>
      <div class="modal-footer">
        <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Đã hiểu</button>
      </div>
    </div>
  </div>
</div>
