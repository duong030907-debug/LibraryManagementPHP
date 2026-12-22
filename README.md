# LibraryManagementPHP

## Project structure

```text
LibraryManagementPHP/
├── auth/               # Login, registration, profile and logout
├── book/               # Book details
├── borrow/             # Active loans, history, details and overdue loans
├── documents/          # Public digital document catalog, upload and download
├── feedback/           # Anonymous feedback form
├── admin/
│   ├── books/          # Book management UI
│   ├── borrowing/      # Loans and returns
│   ├── users/          # Accounts and history
│   ├── documents/      # Digital documents
│   ├── feedback/       # Anonymous feedback
│   ├── reviews/        # Comment moderation
│   └── reports.php     # Admin reports
├── app/
│   ├── auth.php        # Session and CSRF helpers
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
├── error.php           # Public error page
├── library_management.sql
└── README.md
```

This follows the BE1_DB directory layout, using books instead of products. Empty directories are tracked with `.gitkeep` until they are needed.

## Reusable PHP components

The UI uses Bootstrap 5.3.8 and Bootstrap Icons, with a small color-only stylesheet at `public/css/style.css` and no PHP framework. All layout and spacing remain Bootstrap utilities.

- `app/components/head.php`: metadata, Bootstrap CSS, icons, and the color stylesheet; set `$pageTitle` and `$basePath` when needed. Set `$bootstrapOnly = true` to omit the color stylesheet.
- `app/components/navbar.php`: navigation; set `$activePage` to `'books'` or `'documents'` and `$basePath` to `''` for root pages or `'../'` for pages one folder deep.
- `app/components/breadcrumb.php`: home link and current page; set `$breadcrumbTitle` and `$basePath`.
- `app/components/book-card.php`: render a card using `$book` (id, title, author, category, publisher, description, available, total) and `$modalId`.
- `app/components/message.php`: preview/message modal; set `$modalId`, `$modalTitle` and `$modalMessage`.
- `app/components/auth-form.php`: shared login and registration form, using stock Bootstrap classes.
- `app/components/logout-form.php`: POST logout form with CSRF protection.
- `app/components/footer.php`: shared site footer for public and admin pages.
- `app/components/bootstrap-scripts.php`: shared Bootstrap JS bundle.

Example (from a root-level page):

```php
<?php
require_once __DIR__ . '/app/auth.php';
$currentUser = authCurrentUser();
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
2. Use PHP 8.x with the `mysqli` extension and `mysqlnd`. The database settings in `config/database.php` default to `localhost:3306`, user `root`, and a blank password for local development. Set `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASSWORD`, or `DB_NAME` in the PHP environment if your setup differs.
3. Run `php -S localhost:8000`. The catalog, book details, login, registration, profile, loan lists/details, digital documents and feedback submission use MySQL. Book reservation and review submission on the existing catalog/detail screens, loan confirmation/returns/fine settlement, and admin management actions are still previews.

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

Only after the verification query returns no rows, remove the old relationship and start the updated app:

```sql
ALTER TABLE `books` DROP FOREIGN KEY `fk_books_category`, DROP COLUMN `category_id`;
```

The catalog displays each book once and matches any of its active categories. Books with no active category stay visible as uncategorized, soft-deleted books return 404 on the detail page, and soft-deleted reviews are omitted from the list and average rating.

## Authentication

- `auth/register.php`: register a STUDENT account with full name, username (3–50 characters), optional unique email, and a password (at least 6 characters, at most 72 bytes).
- `auth/login.php`: authenticate an active, non-deleted user with the stored BCrypt password hash. ADMIN and LIBRARIAN are directed to the admin area; STUDENT is directed to the catalog.
- `auth/logout.php`: ends the current session through a POST form.
- The public navbar links to the user's profile, active loans, loan history and feedback and shows the logout button. Guests can browse the catalog and open the auth pages; the admin preview requires an active ADMIN or LIBRARIAN account.

For an existing database, check that there are no duplicate non-null email addresses before adding the unique email index (fresh imports already include it):

```sql
SELECT email, COUNT(*) FROM users WHERE email IS NOT NULL GROUP BY email HAVING COUNT(*) > 1;
-- Run only if the query returns no rows and uq_users_email does not already exist:
ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);
```

No default admin password is installed. To create the first administrator in a local development database, register an account normally, then assign it the ADMIN role using a trusted database administrator session:

```sql
UPDATE users
JOIN roles ON roles.name = 'ADMIN' AND roles.deleted_at IS NULL
SET users.role_id = roles.id
WHERE users.username = 'your-registered-username';
```

Sign in with that account to open the admin preview. Role and active status are checked from the database, not trusted from form input.

For public deployment, configure HTTPS and server-side login/registration rate limiting.

## Admin UI preview

Sign in as an ADMIN or LIBRARIAN and open `admin/index.php` (or the **Quản trị** link in the catalog).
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

The admin management UI is a prototype: Bootstrap 5.3.8, Bootstrap Icons and the existing
color overrides. Search and write actions open a preview dialog. Login and role checks protect the preview, but admin management operations (input validation, upload, code verification, database writes) are not implemented. The overdue and profanity toggles only select example rows.

## Public pages ported from the Java application

| Java view / route | PHP entry point |
| --- | --- |
| `auth/profile.jsp` | `auth/profile.php` |
| `borrow/active.jsp` | `borrow/active.php` |
| `borrow/history.jsp` | `borrow/history.php` |
| `borrow/detail.jsp` | `borrow/detail.php?id=1` |
| `/borrow/overdue` | `borrow/overdue.php` (staff only) |
| `documents/list.jsp` | `documents/index.php` |
| `documents/upload.jsp` | `documents/upload.php` |
| `/documents/download/{id}` | `documents/download.php?id=1` |
| `feedback/list.jsp` | `feedback/index.php` |
| `error.jsp` | `error.php?status=404` |

These pages share the existing navigation, footer and Bootstrap components. Their layouts use Bootstrap only. No database migration is needed against the current schema.

Students see only their own active loans/history; staff see all records and overdue loans. Pickup/return codes are returned from the query only for the owner, and code search is owner-only. Staff can display their own history using `borrow/history.php?mine=1`. Loan pages are read-only; existing reservation, confirmation, and admin previews are unchanged.

The public digital document catalog is accessible to guests. Sign in to upload; only staff may soft-delete documents from the public catalog. Files are stored in `digital_documents.file_data` rather than an executable web directory. The application allows PDF, DOC and DOCX up to 50 MiB. Enable PHP `fileinfo` and `zip` (for DOCX) in addition to `mysqli` / `mysqlnd`; set `upload_max_filesize=50M`, `post_max_size=55M`, `memory_limit=256M`, and MySQL `max_allowed_packet` to at least 64 MiB to support the maximum upload. Public deployments should also enforce upload rate limits and scan files for malware.

Feedback submission stores only title and text in the existing `feedback` table. The old admin feedback preview still uses demo data; there is no sender identity or submission history shown.

### Manual smoke test

- Browse the catalog and digital documents as a guest; opening profile, loans, feedback or upload should redirect to login.
- Sign in as a student. Check profile and empty loan views; with sample loan records, confirm the student's own codes appear and accessing another user's detail returns 404.
- Sign in as a librarian or admin. Confirm the overdue view is accessible and other users' codes stay hidden; students must receive 403 for the overdue view.
- Upload a small valid PDF and verify search, filter, PDF viewing, file download and download count. Submit a renamed non-document and confirm it is rejected. Verify a student cannot delete a document.
- Send anonymous feedback and confirm the database row has title/content but no sender ID or name. Refresh the confirmation page; it must not submit again.

