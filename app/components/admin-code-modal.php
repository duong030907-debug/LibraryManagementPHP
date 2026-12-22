<?php foreach (['loanCodeModal' => 'Nhập mã mượn/trả', 'pickupModal' => 'Xác nhận giao sách', 'returnModal' => 'Xác nhận trả sách'] as $codeModalId => $codeTitle): ?>
<div class="modal fade" id="<?= $codeModalId ?>" tabindex="-1" aria-labelledby="<?= $codeModalId ?>Title" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h2 class="modal-title fs-5" id="<?= $codeModalId ?>Title"><?= $codeTitle ?></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button></div>
      <div class="modal-body">
        <label class="form-label" for="<?= $codeModalId ?>Input">Nhập mã 5 chữ số</label>
        <input class="form-control form-control-lg" id="<?= $codeModalId ?>Input" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" autocomplete="off" placeholder="00000">
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#adminDemoModal">Xác nhận</button></div>
    </div>
  </div>
</div>
<?php endforeach; ?>
