<?php
// Public pages set $pageTitle, $basePath and $activePage before including this component.
$bootstrapOnly = true;
$breadcrumbTitle = $breadcrumbTitle ?? $pageTitle;
?>
<!doctype html>
<html lang="vi">
<?php require __DIR__ . '/head.php'; ?>
<body class="bg-body-tertiary min-vh-100 d-flex flex-column">
  <?php require __DIR__ . '/navbar.php'; ?>
  <main class="container flex-grow-1 pb-5">
    <?php require __DIR__ . '/breadcrumb.php'; ?>
