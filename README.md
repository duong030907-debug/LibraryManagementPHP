# LibraryManagementPHP

## Project structure

```text
LibraryManagementPHP/
├── admin/
│   └── books/          # Future book administration
├── app/
│   ├── components/     # Shared PHP UI templates
│   └── models/         # Future data models
├── config/             # Future database configuration
├── public/
│   ├── css/            # Bootstrap color overrides
│   │   └── style.css
│   ├── images/
│   └── js/
│       └── books.js
├── index.php
└── README.md
```

This follows the BE1_DB directory layout, using books instead of products. Empty directories are tracked with `.gitkeep` until they are needed.

## Reusable PHP components

The UI uses Bootstrap 5.3.8 and Bootstrap Icons, with a small color-only stylesheet at `public/css/style.css` and no PHP framework. All layout and spacing remain Bootstrap utilities.

- `app/components/head.php`: metadata, Bootstrap CSS, icons, and the color stylesheet; set `$pageTitle` and `$basePath` when needed.
- `app/components/navbar.php`: navigation; set `$activePage` to `'books'` or `'documents'` and `$basePath` to `''` for root pages or `'../'` for pages one folder deep.
- `app/components/breadcrumb.php`: home link and current page; set `$breadcrumbTitle` and `$basePath`.
- `app/components/book-card.php`: render a card using `$book` (title, author, category, publisher, description, available, total) and `$modalId`.
- `app/components/modal.php`: preview/message modal; set `$modalId`, `$modalTitle` and `$modalMessage`.
- `app/components/bootstrap-scripts.php`: shared Bootstrap JS bundle.

Example (from a root-level page):

```php
<?php
$pageTitle = 'Thư Viện Sách';
$activePage = 'books';
$basePath = '';
?>
<!doctype html>
<html lang="vi">
<?php require __DIR__ . '/app/components/head.php'; ?>
<body>
    <?php require __DIR__ . '/app/components/navbar.php'; ?>
    <main class="container">
        <!-- Page content -->
    </main>
    <?php require __DIR__ . '/app/components/bootstrap-scripts.php'; ?>
</body>
</html>
```

Use `require` (not `require_once`) to render a component more than once, such as the book cards in `index.php`.

Run the prototype locally using `php -S localhost:8000`. The catalog uses sample data; no database or authentication is implemented.
