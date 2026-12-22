CREATE DATABASE IF NOT EXISTS `library_management`
    DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `library_management`;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `roles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(32) NOT NULL,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_roles_name` (`name`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT NOT NULL AUTO_INCREMENT,
    `role_id` INT UNSIGNED NOT NULL,
    `username` VARCHAR(191) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NULL,
    `active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_username` (`username`),
    UNIQUE KEY `uq_users_email` (`email`),
    CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_categories_name` (`name`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `books` (
    `id` BIGINT NOT NULL AUTO_INCREMENT,
    `isbn` CHAR(13) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `author` VARCHAR(255) NOT NULL,
    `publisher` VARCHAR(255) NULL,
    `publish_year` INT NULL,
    `description` TEXT NULL,
    `cover_type` VARCHAR(255) NULL,
    `image_path` VARCHAR(1024) NULL,
    `cover_image` LONGBLOB NULL,
    `total_copies` INT UNSIGNED NOT NULL DEFAULT 1,
    `available_copies` INT UNSIGNED NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_books_isbn` (`isbn`),
    CONSTRAINT `chk_books_copies` CHECK (`available_copies` <= `total_copies`)
) ENGINE=InnoDB;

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

CREATE TABLE IF NOT EXISTS `borrow_records` (
    `id` BIGINT NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT NOT NULL,
    `book_id` BIGINT NOT NULL,
    `borrow_date` DATE NOT NULL,
    `due_date` DATE NULL,
    `return_date` DATE NULL,
    `status` ENUM('PENDING', 'ACTIVE', 'RETURNED', 'RETURNED_LATE') NOT NULL DEFAULT 'ACTIVE',
    `notes` TEXT NULL,
    `fine_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `fine_paid` BOOLEAN NOT NULL DEFAULT FALSE,
    `pickup_code` CHAR(5) CHARACTER SET ascii COLLATE ascii_bin NULL,
    `return_code` CHAR(5) CHARACTER SET ascii COLLATE ascii_bin NULL,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `open_book_id` BIGINT GENERATED ALWAYS AS (
        CASE WHEN `deleted_at` IS NULL AND `status` IN ('PENDING', 'ACTIVE') THEN `book_id` ELSE NULL END
    ) STORED,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_borrow_open_user_book` (`user_id`, `open_book_id`),
    KEY `idx_borrow_user_history` (`user_id`, `book_id`, `borrow_date`),
    KEY `idx_borrow_status_due_date` (`status`, `due_date`),
    KEY `idx_borrow_pickup_code` (`pickup_code`),
    KEY `idx_borrow_return_code` (`return_code`),
    CONSTRAINT `chk_borrow_fine` CHECK (`fine_amount` >= 0),
    CONSTRAINT `fk_borrow_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
    CONSTRAINT `fk_borrow_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `digital_documents` (
    `id` BIGINT NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `author` VARCHAR(255) NULL,
    `description` TEXT NULL,
    `document_type` VARCHAR(50) NOT NULL DEFAULT 'OTHER',
    `file_name` VARCHAR(255) NOT NULL,
    `content_type` VARCHAR(255) NULL,
    `file_size` BIGINT NOT NULL,
    `file_data` LONGBLOB NOT NULL,
    `download_count` BIGINT NOT NULL DEFAULT 0,
    `uploaded_by` BIGINT NULL,
    `uploaded_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `chk_documents_size` CHECK (`file_size` >= 0),
    CONSTRAINT `chk_documents_downloads` CHECK (`download_count` >= 0),
    CONSTRAINT `fk_documents_uploader` FOREIGN KEY (`uploaded_by`)
        REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `reviews` (
    `user_id` BIGINT NOT NULL,
    `book_id` BIGINT NOT NULL,
    `reviewer_name` VARCHAR(255) NOT NULL,
    `rating` TINYINT UNSIGNED NOT NULL,
    `comment` VARCHAR(1000) NOT NULL,
    `review_date` DATE NOT NULL,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`user_id`, `book_id`),
    KEY `idx_reviews_book_date` (`book_id`, `review_date`),
    CONSTRAINT `chk_reviews_rating` CHECK (`rating` BETWEEN 1 AND 10),
    CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_reviews_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `feedback` (
    `id` BIGINT NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `content` TEXT NOT NULL,
    `handled_by` VARCHAR(255) NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Demo data for local development.
START TRANSACTION;

INSERT INTO `roles` (`name`) VALUES ('ADMIN'), ('LIBRARIAN'), ('STUDENT')
ON DUPLICATE KEY UPDATE `id` = `roles`.`id`;

-- Demo account password: DemoLibrary2026!
INSERT INTO `users` (`role_id`, `username`, `password_hash`, `full_name`, `email`, `active`)
SELECT `roles`.`id`, demo.username, demo.password_hash, demo.full_name, demo.email, demo.active
FROM (
    SELECT 'ADMIN' AS role_name, 'demo_admin' AS username,
        '$2y$10$wkmqozw1O/SrC5o4OwED0OFkLrHqTKf8tt4Hf7NjAirwK3FA9DLim' AS password_hash,
        'Phạm Gia Bảo' AS full_name, 'demo.admin@example.com' AS email, TRUE AS active
    UNION ALL SELECT 'LIBRARIAN', 'demo_thuthu',
        '$2y$10$iY9hrrqVq.tE319S.MIUGuuQFLx2yFI9Uj77SWDlJQKIMwvGvLQeS',
        'Lê Thu Hà', 'demo.thuthu@example.com', TRUE
    UNION ALL SELECT 'STUDENT', 'demo_minhanh',
        '$2y$10$q21Q/YWewy48bn9oEVa.5OSuNH49uLubxAmY6jU8nhvCpnuucEhgu',
        'Nguyễn Minh Anh', 'demo.minhanh@example.com', TRUE
    UNION ALL SELECT 'STUDENT', 'demo_hoangnam',
        '$2y$10$Wybqsdlki4BsulWXK415F.Y.sFVdHD8CT71VjhJfEOZKR/mLzT1Vm',
        'Trần Hoàng Nam', 'demo.hoangnam@example.com', FALSE
) AS demo
JOIN `roles` ON `roles`.`name` = demo.role_name
ON DUPLICATE KEY UPDATE `id` = `users`.`id`;

INSERT INTO `categories` (`name`)
VALUES ('Kỹ năng'), ('Lập trình'), ('Công nghệ'), ('Văn học'), ('Khoa học'), ('Lịch sử')
ON DUPLICATE KEY UPDATE `id` = `categories`.`id`;

INSERT INTO `books` (`isbn`, `title`, `author`, `publisher`, `publish_year`,
    `description`, `cover_type`, `total_copies`, `available_copies`)
VALUES
    ('9780671027032', 'How to Win Friends and Influence People', 'Dale Carnegie',
        'Pocket Books', 1998, 'Những nguyên tắc giao tiếp và xây dựng quan hệ.', 'Bìa mềm', 8, 8),
    ('9780132350884', 'Clean Code', 'Robert C. Martin',
        'Prentice Hall', 2008, 'Các nguyên tắc viết mã nguồn dễ bảo trì.', 'Bìa mềm', 5, 5),
    ('9780134685991', 'Effective Java', 'Joshua Bloch',
        'Addison-Wesley', 2018, 'Hướng dẫn lập trình Java hiệu quả.', 'Bìa mềm', 3, 3),
    ('9780201616224', 'The Pragmatic Programmer', 'Andrew Hunt và David Thomas',
        'Addison-Wesley', 1999, 'Kinh nghiệm thực hành dành cho người phát triển phần mềm.', 'Bìa mềm', 4, 4),
    ('9780156012195', 'The Little Prince', 'Antoine de Saint-Exupéry',
        'Mariner Books', 2000, 'Một câu chuyện về tình bạn, trách nhiệm và cách nhìn thế giới.', 'Bìa mềm', 6, 6),
    ('9780345539434', 'Cosmos', 'Carl Sagan',
        'Ballantine Books', 2013, 'Hành trình khám phá vũ trụ và lịch sử khoa học.', 'Bìa mềm', 4, 4),
    ('9780062316110', 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari',
        'Harper', 2015, 'Khái lược lịch sử loài người và các bước ngoặt của xã hội.', 'Bìa cứng', 3, 3)
ON DUPLICATE KEY UPDATE `id` = `books`.`id`;

INSERT INTO `book_categories` (`book_id`, `category_id`)
SELECT `books`.`id`, `categories`.`id`
FROM (
    SELECT '9780671027032' AS isbn, 'Kỹ năng' AS category_name
    UNION ALL SELECT '9780132350884', 'Lập trình'
    UNION ALL SELECT '9780134685991', 'Lập trình'
    UNION ALL SELECT '9780201616224', 'Lập trình'
    UNION ALL SELECT '9780201616224', 'Công nghệ'
    UNION ALL SELECT '9780156012195', 'Văn học'
    UNION ALL SELECT '9780345539434', 'Khoa học'
    UNION ALL SELECT '9780062316110', 'Lịch sử'
) AS demo
JOIN `books` ON `books`.`isbn` = demo.isbn
JOIN `categories` ON `categories`.`name` = demo.category_name
ON DUPLICATE KEY UPDATE `book_id` = `book_categories`.`book_id`;

-- Dates are relative to account creation so the initial demo has both current and overdue loans.
-- Reserve only the copies checked out or held by this import.
INSERT INTO `borrow_records` (`user_id`, `book_id`, `borrow_date`, `due_date`,
    `status`, `notes`, `return_code`)
SELECT u.id, b.id, DATE_SUB(DATE(u.created_at), INTERVAL demo.days_ago DAY),
    DATE_ADD(DATE(u.created_at), INTERVAL demo.due_offset DAY),
    'ACTIVE', demo.notes, demo.return_code
FROM (
    SELECT 'demo_thuthu' AS username, 7 AS days_ago, 7 AS due_offset,
        'Đang trong thời hạn mượn.' AS notes, '62041' AS return_code
    UNION ALL SELECT 'demo_minhanh', 17, -3, 'Khoản mượn quá hạn.', '62042'
) AS demo
JOIN `users` AS u ON u.username = demo.username
JOIN `books` AS b ON b.isbn = '9780132350884'
WHERE u.active AND u.deleted_at IS NULL AND b.deleted_at IS NULL AND b.available_copies >= 2
    AND NOT EXISTS (
        SELECT 1 FROM `borrow_records` AS previous
        WHERE previous.user_id = u.id AND previous.book_id = b.id
            AND (previous.open_book_id = b.id
                OR previous.borrow_date = DATE_SUB(DATE(u.created_at), INTERVAL demo.days_ago DAY))
    );

SET @demo_checked_out = ROW_COUNT();
UPDATE `books`
SET `available_copies` = `available_copies` - @demo_checked_out
WHERE `isbn` = '9780132350884' AND @demo_checked_out > 0;

INSERT INTO `borrow_records` (`user_id`, `book_id`, `borrow_date`, `status`, `notes`, `pickup_code`)
SELECT u.id, b.id, DATE(u.created_at), 'PENDING', 'Nhận tại quầy thư viện.', '51021'
FROM `users` AS u JOIN `books` AS b ON b.isbn = '9780671027032'
WHERE u.username = 'demo_minhanh' AND u.active AND u.deleted_at IS NULL
    AND b.deleted_at IS NULL AND b.available_copies > 0
    AND NOT EXISTS (
        SELECT 1 FROM `borrow_records` AS previous
        WHERE previous.user_id = u.id AND previous.book_id = b.id
            AND (previous.open_book_id = b.id OR previous.borrow_date = DATE(u.created_at))
    );

SET @demo_held = ROW_COUNT();
UPDATE `books`
SET `available_copies` = `available_copies` - @demo_held
WHERE `isbn` = '9780671027032' AND @demo_held > 0;

INSERT INTO `borrow_records` (`user_id`, `book_id`, `borrow_date`, `due_date`, `return_date`,
    `status`, `notes`, `fine_amount`, `fine_paid`)
SELECT u.id, b.id, DATE_SUB(DATE(u.created_at), INTERVAL demo.days_ago DAY),
    DATE_ADD(DATE(u.created_at), INTERVAL demo.due_offset DAY),
    DATE_ADD(DATE(u.created_at), INTERVAL demo.return_offset DAY),
    demo.status, demo.notes, demo.fine, demo.paid
FROM (
    SELECT 'demo_minhanh' AS username, '9780134685991' AS isbn, 32 AS days_ago, -18 AS due_offset, -20 AS return_offset,
        'RETURNED' AS status, 'Trả sách trước hạn.' AS notes, 0.00 AS fine, FALSE AS paid
    UNION ALL SELECT 'demo_hoangnam', '9780134685991', 27, -13, -10,
        'RETURNED_LATE', 'Trả sách trễ ba ngày.', 6000.00, FALSE
    UNION ALL SELECT 'demo_minhanh', '9780156012195', 46, -32, -30,
        'RETURNED_LATE', 'Đã thanh toán tiền phạt tại quầy.', 4000.00, TRUE
) AS demo
JOIN `users` AS u ON u.username = demo.username
JOIN `books` AS b ON b.isbn = demo.isbn
WHERE u.deleted_at IS NULL AND b.deleted_at IS NULL
    AND NOT EXISTS (
        SELECT 1 FROM `borrow_records` AS previous
        WHERE previous.user_id = u.id AND previous.book_id = b.id
            AND previous.borrow_date = DATE_SUB(DATE(u.created_at), INTERVAL demo.days_ago DAY)
    );

INSERT INTO `digital_documents` (`title`, `author`, `description`, `document_type`, `file_name`,
    `content_type`, `file_size`, `file_data`, `download_count`, `uploaded_by`)
SELECT demo.title, demo.author, demo.description, demo.document_type, demo.file_name,
    'text/plain; charset=utf-8', OCTET_LENGTH(demo.file_data), demo.file_data, demo.downloads, u.id
FROM (
    SELECT 'Giáo trình cơ sở dữ liệu' AS title, 'Khoa CNTT' AS author,
        'Đề cương mẫu về hệ quản trị cơ sở dữ liệu.' AS description, 'TEXTBOOK' AS document_type,
        'demo-co-so-du-lieu.txt' AS file_name, 35 AS downloads,
        CONCAT_WS(CHAR(10), 'Giáo trình cơ sở dữ liệu', '1. Mô hình quan hệ và khóa chính',
            '2. Truy vấn SQL và phép nối bảng', '3. Giao dịch và tính toàn vẹn dữ liệu') AS file_data
    UNION ALL SELECT 'Báo cáo lập trình web', 'Nhóm thực hành',
        'Báo cáo mẫu về một ứng dụng tra cứu sách.', 'THESIS', 'demo-bao-cao-web.txt', 12,
        CONCAT_WS(CHAR(10), 'Báo cáo lập trình web', 'Mục tiêu: tra cứu sách theo tiêu đề và tác giả.',
            'Kết quả: danh mục hỗ trợ tìm kiếm và hiển thị số bản còn lại.')
    UNION ALL SELECT 'Hướng dẫn sử dụng thư viện', 'Thư viện',
        'Thông tin mẫu dành cho bạn đọc mới.', 'OTHER', 'demo-huong-dan-thu-vien.txt', 0,
        CONCAT_WS(CHAR(10), 'Hướng dẫn sử dụng thư viện', 'Tra cứu sách trước khi đến quầy.',
            'Kiểm tra hạn trả và giữ gìn sách trong thời gian mượn.')
) AS demo
JOIN `users` AS u ON u.username = 'demo_thuthu'
WHERE NOT EXISTS (
    SELECT 1 FROM `digital_documents` AS existing WHERE existing.file_name = demo.file_name
);

INSERT INTO `reviews` (`user_id`, `book_id`, `reviewer_name`, `rating`, `comment`, `review_date`)
SELECT u.id, b.id, u.full_name, demo.rating, demo.comment,
    DATE_SUB(DATE(u.created_at), INTERVAL demo.days_ago DAY)
FROM (
    SELECT 'demo_minhanh' AS username, '9780134685991' AS isbn, 9 AS rating,
        'Sách giải thích rất dễ hiểu.' AS comment, 20 AS days_ago
    UNION ALL SELECT 'demo_thuthu', '9780132350884', 10, 'Nội dung thiết thực, nhiều ví dụ hay.', 4
    UNION ALL SELECT 'demo_hoangnam', '9780134685991', 3, 'Ví dụ khá khó theo dõi với người mới.', 10
    UNION ALL SELECT 'demo_minhanh', '9780156012195', 10, 'Câu chuyện ngắn nhưng rất đáng suy ngẫm.', 30
) AS demo
JOIN `users` AS u ON u.username = demo.username
JOIN `books` AS b ON b.isbn = demo.isbn
WHERE u.deleted_at IS NULL AND b.deleted_at IS NULL
ON DUPLICATE KEY UPDATE `rating` = `reviews`.`rating`;

INSERT INTO `feedback` (`title`, `content`, `handled_by`, `created_at`)
SELECT demo.title, demo.content, demo.handled_by,
    DATE_SUB(u.created_at, INTERVAL demo.days_ago DAY)
FROM (
    SELECT 'Mở rộng giờ đọc sách' AS title,
        'Mong thư viện mở thêm khung giờ vào buổi chiều.' AS content,
        NULL AS handled_by, 1 AS days_ago
    UNION ALL SELECT 'Thêm tài liệu lập trình',
        'Đề xuất bổ sung giáo trình lập trình web.', 'demo_thuthu', 3
) AS demo
JOIN `users` AS u ON u.username = 'demo_thuthu'
WHERE NOT EXISTS (
    SELECT 1 FROM `feedback` AS existing
    WHERE existing.title = demo.title AND existing.content = demo.content
);

COMMIT;
