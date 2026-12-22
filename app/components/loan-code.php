<?php if ($loan['status'] === 'PENDING' && $loan['pickup_code']): ?>
  <span class="badge text-bg-light border text-body">Mã lấy sách: #<?= e($loan['pickup_code']) ?></span>
<?php elseif ($loan['status'] === 'ACTIVE' && $loan['return_code']): ?>
  <span class="badge text-bg-light border text-body">Mã trả sách: #<?= e($loan['return_code']) ?></span>
<?php endif; ?>
