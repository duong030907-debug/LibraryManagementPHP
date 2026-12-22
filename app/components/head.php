<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle ?? 'Thư Viện Sách', ENT_QUOTES, 'UTF-8') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <?php if (empty($bootstrapOnly)): ?>
  <link href="<?= htmlspecialchars(($basePath ?? '') . 'public/css/style.css', ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet">
  <?php endif; ?>
</head>
