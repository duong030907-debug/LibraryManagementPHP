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
- `app/components/book-card.php`: render a catalog row from `Books::all()` with links to details and the borrow form.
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

1. Import `library_management.sql` into MySQL using phpMyAdmin or the MySQL client. The script creates `library_management` and fills it with demo accounts, a categorized book catalog, borrowing history, downloadable text documents, reviews, and anonymous feedback. Use this seed for local development.
2. Use PHP 8.1+ with `mysqli` and `mysqlnd`, `fileinfo` for document uploads, and `zip` for DOCX validation. The database settings in `config/database.php` default to `localhost:3306`, user `root`, and a blank password for local development. Set `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASSWORD`, or `DB_NAME` in the PHP environment if your setup differs.
3. Run `php -S localhost:8000`. For documents up to 50 MB, set PHP's `upload_max_filesize` to at least `50M`, `post_max_size` above `50M`, and the database's `max_allowed_packet` above 50 MB.

### Upgrade an existing database

Back up the database and stop the app before upgrading. Select `library_management` in your MySQL client (or the database configured for the app). Fresh installs can skip these steps.

If the older schema is missing any `deleted_at` columns, run only the statements for those columns. Existing rows default to `NULL`.

```sql
ALTER TABLE `roles` ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `categories` ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `borrow_records` ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `return_code`;
ALTER TABLE `digital_documents` ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE `reviews` ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE `feedback` ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL;
```

If your import predates `books.deleted_at`, also run `ALTER TABLE books ADD COLUMN deleted_at TIMESTAMP NULL DEFAULT NULL AFTER updated_at;`.

Add any missing `updated_at` columns. Skip the statement for a table if it already has the column. Existing rows in newly migrated tables start with the migration time because no previous update time was recorded.

```sql
ALTER TABLE `roles` ADD COLUMN `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP AFTER `name`;
ALTER TABLE `borrow_records` ADD COLUMN `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP AFTER `return_code`;
ALTER TABLE `digital_documents` ADD COLUMN `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP AFTER `uploaded_at`;
ALTER TABLE `reviews` ADD COLUMN `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP AFTER `review_date`;
```

While `books.category_id` still exists, create the junction table and copy every existing assignment, including assignments to soft-deleted books or categories:

```sql
CREATE TABLE IF NOT EXISTS `book_categories` (
    `book_id` BIGINT NOT NULL,
    `category_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`book_id`, `category_id`),
    KEY `idx_book_categories_category` (`category_id`),
    CONSTRAINT `fk_book_categories_book` FOREIGN KEY (`book_id`)
        REFERENCES `books` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_book_categories_category` FOREIGN KEY (`category_id`)
        REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO `book_categories` (`book_id`, `category_id`)
SELECT `id`, `category_id` FROM `books` WHERE `category_id` IS NOT NULL
ON DUPLICATE KEY UPDATE `book_id` = `book_categories`.`book_id`;

SELECT `books`.`id`, `books`.`category_id`
FROM `books`
LEFT JOIN `book_categories`
    ON `book_categories`.`book_id` = `books`.`id`
    AND `book_categories`.`category_id` = `books`.`category_id`
WHERE `books`.`category_id` IS NOT NULL AND `book_categories`.`book_id` IS NULL;
```

Only after the verification query returns no rows, remove the old relationship:

```sql
ALTER TABLE `books` DROP FOREIGN KEY `fk_books_category`, DROP COLUMN `category_id`;
```

If `open_book_id` was generated from status alone, update it so a deleted reservation does not block a new one:

```sql
ALTER TABLE `borrow_records`
    DROP INDEX `uq_borrow_open_user_book`,
    MODIFY COLUMN `open_book_id` BIGINT GENERATED ALWAYS AS (
        CASE WHEN `deleted_at` IS NULL AND `status` IN ('PENDING', 'ACTIVE') THEN `book_id` ELSE NULL END
    ) STORED,
    ADD UNIQUE KEY `uq_borrow_open_user_book` (`user_id`, `open_book_id`);
```

Earlier seed data did not reserve a copy for pending loans. Check that open
loans do not exceed total stock, then reserve any copies missing from the
available count:

```sql
SELECT b.id, b.total_copies, COUNT(r.id) AS open_copies
FROM books AS b JOIN borrow_records AS r ON r.open_book_id = b.id
GROUP BY b.id, b.total_copies HAVING COUNT(r.id) > b.total_copies;
```

If that query returns no rows, run:

```sql
UPDATE books AS b
JOIN (
    SELECT book_id, COUNT(*) AS open_copies
    FROM borrow_records WHERE open_book_id IS NOT NULL GROUP BY book_id
) AS loans ON loans.book_id = b.id
SET b.available_copies = CAST(b.total_copies AS SIGNED) - loans.open_copies
WHERE b.total_copies >= loans.open_copies
    AND b.available_copies > CAST(b.total_copies AS SIGNED) - loans.open_copies;
```

Start the updated app after all applicable steps are complete.

The catalog groups books by active category and counts each matching book once. Books with no active category stay visible as uncategorized, soft-deleted books return 404 on the detail page, and soft-deleted reviews are omitted from the list and average rating.

## Admin workflows

Open `admin/index.php` (or the **Quản trị** link in the catalog).
The admin UI is based on the Java application's
[FEATURES.md](https://github.com/duong030907-debug/LibraryManagement/blob/main/FEATURES.md)
and its current JSP admin views.

| Section | PHP entry point |
| --- | --- |
| Reports and weekly borrowing statistics | `admin/reports.php` |
| Book inventory, cover uploads, and trash | `admin/books/index.php`, `form.php`, `trash.php` |
| Borrowing, returns, overdue records, code dialogs and fines | `admin/borrowing/index.php`, `form.php`, `detail.php` |
| Users, roles and borrowing history | `admin/users/index.php`, `form.php`, `history.php` |
| Digital documents and upload/edit UI | `admin/documents/index.php`, `form.php` |
| Anonymous feedback | `admin/feedback/index.php` |
| Reviews and profanity filter | `admin/reviews/index.php` |

Shared admin templates in `app/components/`: `admin-start.php`, `admin-end.php`,
`admin-sidebar.php`, `admin-search.php`, `admin-form.php`, `admin-field.php`,
`admin-action.php`, `admin-stat-card.php` and `admin-code-modal.php`.
Librarians and administrators can manage library records. Only administrators
can change accounts and permanently delete books from the trash.
