-- =============================================
-- NEXTALK FORUM - DATABASE FIX
-- =============================================

-- 1. Create and use the database
DROP DATABASE IF EXISTS `nextalk`;
CREATE DATABASE `nextalk` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `nextalk`;

-- 2. Users Table
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `bio` VARCHAR(255) DEFAULT 'New member 👋',
  `avatar_color` VARCHAR(40) DEFAULT '#6C3BFF,#8B5FFF',
  `is_admin` TINYINT(1) DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Categories Table
CREATE TABLE `categories` (
  `id` VARCHAR(30) PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `icon` VARCHAR(10) NOT NULL,
  `color` VARCHAR(10) NOT NULL,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB;

-- 4. Threads Table
CREATE TABLE `threads` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` VARCHAR(30) NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `body` TEXT NOT NULL,
  `author_id` INT NOT NULL,
  `votes` INT DEFAULT 0,
  `views` INT DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Replies Table
CREATE TABLE `replies` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `thread_id` INT NOT NULL,
  `body` TEXT NOT NULL,
  `author_id` INT NOT NULL,
  `votes` INT DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`thread_id`) REFERENCES `threads`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Votes Table
CREATE TABLE `votes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `thread_id` INT DEFAULT NULL,
  `reply_id` INT DEFAULT NULL,
  `value` TINYINT NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`thread_id`) REFERENCES `threads`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`reply_id`) REFERENCES `replies`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_thread_vote` (`user_id`, `thread_id`),
  UNIQUE KEY `unique_reply_vote` (`user_id`, `reply_id`)
) ENGINE=InnoDB;

-- 7. Contacts Table
CREATE TABLE `contacts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(50) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 8. Seed Data (Default Users - All passwords are 'pass123')
INSERT INTO `users` (`id`, `name`, `username`, `password`, `bio`, `is_admin`) VALUES
(1, 'Admin User', 'admin', '$2y$10$gzLeP59RgJYHnrdSMIf/r.JJA5xuQMEhQB.xr6mgfgZdFDKmLgzxC', 'Forum Administrator', 1),
(2, 'Jojea Angela', 'jojea', '$2y$10$gzLeP59RgJYHnrdSMIf/r.JJA5xuQMEhQB.xr6mgfgZdFDKmLgzxC', 'Developer', 0);

INSERT INTO `categories` (`id`, `name`, `description`, `icon`, `color`, `sort_order`) VALUES
('tech', 'Technology', 'Coding and tech news', '💻', '#6C3BFF', 1),
('academics', 'Academics', 'Study and notes', '📚', '#00D9A5', 2);

INSERT INTO `threads` (`id`, `category_id`, `title`, `body`, `author_id`) VALUES
(1, 'tech', 'Welcome to NexTalk!', 'This is the first thread on the new database.', 1);
