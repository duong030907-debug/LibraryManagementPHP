<?php
// Expects $field: name, label; optional type, value, required, options, help, full, attrs.
$fieldName = $field['name'];
$fieldType = $field['type'] ?? 'text';
$fieldValue = $field['value'] ?? '';
$fieldRequired = !empty($field['required']);
?>
<div class="<?= !empty($field['full']) ? 'col-12' : 'col-md-6' ?>">
  <label class="form-label" for="<?= $fieldName ?>"><?= $field['label'] ?><?= $fieldRequired ? ' *' : '' ?></label>
  <?php if ($fieldType === 'select'): ?>
    <select class="form-select" name="<?= $fieldName ?>" id="<?= $fieldName ?>" <?= $fieldRequired ? ' required' : '' ?>>
      <?php foreach ($field['options'] as $optionValue => $optionLabel): ?>
        <option value="<?= htmlspecialchars((string) $optionValue, ENT_QUOTES, 'UTF-8') ?>" <?= (string) $optionValue === (string) $fieldValue ? ' selected' : '' ?>><?= htmlspecialchars($optionLabel, ENT_QUOTES, 'UTF-8') ?></option>
      <?php endforeach; ?>
    </select>
  <?php elseif ($fieldType === 'textarea'): ?>
    <textarea class="form-control" id="<?= $fieldName ?>" name="<?= $fieldName ?>" rows="4" <?= $fieldRequired ? ' required' : '' ?>><?= htmlspecialchars((string) $fieldValue, ENT_QUOTES, 'UTF-8') ?></textarea>
  <?php else: ?>
    <input class="form-control" type="<?= $fieldType ?>" id="<?= $fieldName ?>" name="<?= $fieldName ?>" <?= !in_array($fieldType, ['file', 'password'], true) ? ' value="' . htmlspecialchars((string) $fieldValue, ENT_QUOTES, 'UTF-8') . '"' : '' ?><?= $fieldRequired ? ' required' : '' ?> <?= $field['attrs'] ?? '' ?>>
  <?php endif; ?>
  <?php if (!empty($field['help'])): ?><div class="form-text"><?= $field['help'] ?></div><?php endif; ?>
</div>