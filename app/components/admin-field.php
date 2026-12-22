<?php
// Expects $field: name, label; optional type, value, required, options, help, full, attrs.
$fieldName = $field['name'];
$fieldType = $field['type'] ?? 'text';
$fieldValue = $field['value'] ?? '';
$fieldRequired = !empty($field['required']);
?>
<div class="<?= !empty($field['full']) ? 'col-12' : 'col-md-6' ?>">
  <label class="form-label" for="<?= $fieldName ?>"><?= $field['label'] ?><?= $fieldRequired ? ' *' : '' ?></label>
  <?php if (in_array($fieldType, ['select', 'multiple'], true)): ?>
    <select class="form-select" name="<?= $fieldName ?><?= $fieldType === 'multiple' ? '[]' : '' ?>" id="<?= $fieldName ?>" <?= $fieldRequired ? ' required' : '' ?> <?= $fieldType === 'multiple' ? 'multiple' : '' ?>>
      <?php foreach ($field['options'] as $optionValue => $optionLabel): ?>
        <option value="<?= e($optionValue) ?>" <?= in_array((string) $optionValue, array_map('strval', (array) $fieldValue), true) ? 'selected' : '' ?>><?= e($optionLabel) ?></option>
      <?php endforeach; ?>
    </select>
  <?php elseif ($fieldType === 'textarea'): ?>
    <textarea class="form-control" id="<?= $fieldName ?>" name="<?= $fieldName ?>" rows="4" <?= $fieldRequired ? ' required' : '' ?>><?= htmlspecialchars((string) $fieldValue, ENT_QUOTES, 'UTF-8') ?></textarea>
  <?php else: ?>
    <input class="form-control" type="<?= $fieldType ?>" id="<?= $fieldName ?>" name="<?= $fieldName ?>" <?= !in_array($fieldType, ['file', 'password'], true) ? ' value="' . htmlspecialchars((string) $fieldValue, ENT_QUOTES, 'UTF-8') . '"' : '' ?><?= $fieldRequired ? ' required' : '' ?> <?= $field['attrs'] ?? '' ?>>
  <?php endif; ?>
  <?php if (!empty($field['help'])): ?><div class="form-text"><?= e($field['help']) ?></div><?php endif; ?>
</div>
