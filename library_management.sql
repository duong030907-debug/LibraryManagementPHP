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
        CASE WHEN `status` IN ('PENDING', 'ACTIVE') THEN `book_id` ELSE NULL END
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

INSERT INTO `roles` (`name`) VALUES ('ADMIN'), ('LIBRARIAN'), ('STUDENT')
ON DUPLICATE KEY UPDATE `id` = `roles`.`id`;

-- Keep the existing public catalog example available after a fresh import.
INSERT INTO `categories` (`name`) VALUES ('Kỹ năng')
ON DUPLICATE KEY UPDATE `id` = `categories`.`id`;

INSERT INTO `books` (`isbn`, `title`, `author`, `publisher`,
    `description`, `total_copies`, `available_copies`)
VALUES ('9780671027032', 'How to Win Friends and Influence People',
    'Dale Carnegie', 'Pocket Books', 'Những nguyên tắc giao tiếp và xây dựng quan hệ.', 8, 8)
ON DUPLICATE KEY UPDATE `id` = `books`.`id`;

INSERT INTO `book_categories` (`book_id`, `category_id`)
SELECT `books`.`id`, `categories`.`id`
FROM `books` CROSS JOIN `categories`
WHERE `books`.`isbn` = '9780671027032' AND `categories`.`name` = 'Kỹ năng'
ON DUPLICATE KEY UPDATE `book_id` = `book_categories`.`book_id`;
