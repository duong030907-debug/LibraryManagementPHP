# LibraryManagementPHP

## Reusable PHP components

The UI uses Bootstrap 5.3.8 and Bootstrap Icons, without custom CSS or a PHP framework.

- `components/head.php`: metadata, Bootstrap CSS and icons; set `$pageTitle`.
- `components/navbar.php`: navigation; set `$activePage` to `'books'` or `'documents'` and `$basePath` to `''` for root pages or `'../'` for pages one folder deep.
- `components/breadcrumb.php`: home link and current page; set `$breadcrumbTitle` and `$basePath`.
- `components/book-card.php`: render a card using `$book` (title, author, category, publisher, description, available, total) and `$modalId`.
- `components/modal.php`: preview/message modal; set `$modalId`, `$modalTitle` and `$modalMessage`.
- `components/bootstrap-scripts.php`: shared Bootstrap JS bundle.

Example (from a root-level page):

```php
<?php
$pageTitle = 'Thư Viện Sách';
$activePage = 'books';
$basePath = '';
?>
<!doctype html>
<html lang="vi">
<?php require __DIR__ . '/components/head.php'; ?>
<body>
    <?php require __DIR__ . '/components/navbar.php'; ?>
    <main class="container">
        <!-- Page content -->
    </main>
    <?php require __DIR__ . '/components/bootstrap-scripts.php'; ?>
</body>
</html>
```

Use `require` (not `require_once`) to render a component more than once, such as the book cards in `index.php`.

Run the prototype locally using `php -S localhost:8000`. The catalog uses sample data; no database or authentication is implemented.
