# LibraryManagementPHP

## Project structure

```text
LibraryManagementPHP/
├── admin/
│   ├── books/          # Book management UI
│   ├── borrowing/      # Loans and returns
│   ├── users/          # Accounts and history
│   ├── documents/      # Digital documents
│   ├── feedback/       # Anonymous feedback
│   ├── reviews/        # Comment moderation
│   └── reports.php     # Admin reports
├── app/
│   ├── components/     # Shared PHP UI templates
│   └── models/         # Shared mysqli connection and catalog queries
├── config/             # Database connection settings
├── public/
│   ├── css/            # Bootstrap color overrides
│   │   └── style.css
│   ├── images/
│   └── js/
│       └── books.js
├── index.php
├── library_management.sql
└── README.md
```

This follows the BE1_DB directory layout, using books instead of products. Empty directories are tracked with `.gitkeep` until they are needed.

## Reusable PHP components

The UI uses Bootstrap 5.3.8 and Bootstrap Icons, with a small color-only stylesheet at `public/css/style.css` and no PHP framework. All layout and spacing remain Bootstrap utilities.

- `app/components/head.php`: metadata, Bootstrap CSS, icons, and the color stylesheet; set `$pageTitle` and `$basePath` when needed.
- `app/components/navbar.php`: navigation; set `$activePage` to `'books'` or `'documents'` and `$basePath` to `''` for root pages or `'../'` for pages one folder deep.
- `app/components/breadcrumb.php`: home link and current page; set `$breadcrumbTitle` and `$basePath`.
- `app/components/book-card.php`: render a card using `$book` (id, title, author, category, publisher, description, available, total) and `$modalId`.
- `app/components/message.php`: preview/message modal; set `$modalId`, `$modalTitle` and `$modalMessage`.
- `app/components/footer.php`: shared site footer for public and admin pages.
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
    <?php require __DIR__ . '/app/components/footer.php'; ?>
    <?php require __DIR__ . '/app/components/bootstrap-scripts.php'; ?>
</body>
</html>
```

Use `require` (not `require_once`) to render a component more than once, such as the book cards in `index.php`.

## Database setup

1. Import `library_management.sql` into MySQL using phpMyAdmin or the MySQL client. The script creates `library_management` and adds the roles and a sample book.
2. PHP needs the `mysqli` extension with `mysqlnd`. The database settings in `config/database.php` default to `localhost:3306`, user `root`, and a blank password for local development. Set `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASSWORD`, or `DB_NAME` in the PHP environment if your setup differs.
3. Run `php -S localhost:8000`. The catalog and book details read from MySQL. Borrowing, review submission, and the admin pages are still previews.

If you imported the earlier schema, run this once to add soft deletion without changing existing books:

```sql
ALTER TABLE `library_management`.`books`
    ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`;
```

Books with a `deleted_at` timestamp are hidden from the public catalog and return 404 on the detail page.

## Admin UI preview

Open `admin/index.php` (or the **Quản trị** link in the catalog).
The admin UI is based on the Java application's
[FEATURES.md](https://github.com/duong030907-debug/LibraryManagement/blob/main/FEATURES.md)
and its current JSP admin views.

| Section | PHP entry point |
| --- | --- |
| Reports and weekly borrowing statistics | `admin/reports.php` |
| Book inventory and add/edit forms | `admin/books/index.php`, `form.php` |
| Borrowing, returns, overdue records, code dialogs and fines | `admin/borrowing/index.php`, `form.php`, `detail.php` |
| Users, roles and borrowing history | `admin/users/index.php`, `form.php`, `history.php` |
| Digital documents and upload/edit UI | `admin/documents/index.php`, `form.php` |
| Anonymous feedback | `admin/feedback/index.php` |
| Reviews and profanity-filter preview | `admin/reviews/index.php` |

Shared admin templates in `app/components/`: `admin-start.php`, `admin-end.php`,
`admin-sidebar.php`, `admin-search.php`, `admin-form.php`, `admin-field.php`,
`admin-status.php`, `admin-stat-card.php` and `admin-code-modal.php`.
`admin-demo-data.php` provides static fixtures. Query parameters only choose
the fixture or preview state; they do not persist data.

This is a UI prototype: Bootstrap 5.3.8, Bootstrap Icons and the existing
color overrides. Search and write actions open a preview dialog; no authentication,
authorization, input validation, upload, code verification, or database implementation
is included. The overdue and profanity toggles only select example rows.
