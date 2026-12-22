<div class="modal fade" id="loanCodeModal" tabindex="-1" aria-labelledby="loanCodeTitle" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="detail.php">
      <input type="hidden" name="csrf_token" value="<?= e(authToken()) ?>">
      <div class="modal-header"><h2 class="modal-title fs-5" id="loanCodeTitle">Nhập mã mượn/trả</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button></div>
      <div class="modal-body">
        <label class="form-label" for="codeLoanId">Số phiếu</label>
        <input class="form-control mb-3" id="codeLoanId" name="id" type="number" min="1" required>
        <label class="form-label" for="codeLoanAction">Thao tác</label>
        <select class="form-select mb-3" id="codeLoanAction" name="action"><option value="pickup">Giao sách</option><option value="return">Nhận trả</option></select>
        <label class="form-label" for="loanCode">Mã 5 chữ số</label>
        <input class="form-control" id="loanCode" name="code" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" autocomplete="off" required>
      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-primary">Xác nhận</button></div>
    </form>
  </div>
</div>
<script>
document.getElementById('loanCodeModal').addEventListener('show.bs.modal', event => {
    document.getElementById('codeLoanId').value = event.relatedTarget?.dataset.loanId || '';
    document.getElementById('codeLoanAction').value = event.relatedTarget?.dataset.loanAction || 'pickup';
    document.getElementById('loanCode').value = '';
});
</script>
