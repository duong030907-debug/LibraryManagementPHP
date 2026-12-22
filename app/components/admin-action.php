<form method="post" class="d-inline-block" <?= !empty($confirmAction) ? 'onsubmit="return confirm(\'Bạn có chắc muốn thực hiện thao tác này?\')"' : '' ?>>
  <input type="hidden" name="csrf_token" value="<?= e(authToken()) ?>">
  <?php foreach ($actionFields as $name => $value): ?>
    <input type="hidden" name="<?= e($name) ?>" value="<?= e($value) ?>">
  <?php endforeach; ?>
  <button class="btn btn-sm btn-outline-<?= e($actionStyle ?? 'primary') ?>" type="submit"><?= e($actionLabel) ?></button>
</form>
