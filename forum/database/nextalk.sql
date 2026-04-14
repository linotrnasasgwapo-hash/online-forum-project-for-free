-- =============================================
-- NEXTALK FORUM DATABASE
-- Run this in phpMyAdmin or MySQL CLI
-- =============================================

CREATE DATABASE IF NOT EXISTS `nextalk` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `nextalk`;

-- ---- USERS ----
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `bio` VARCHAR(255) DEFAULT 'New member 👋',
  `avatar_color` VARCHAR(40) DEFAULT '#6C3BFF,#8B5FFF',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---- CATEGORIES ----
CREATE TABLE IF NOT EXISTS `categories` (
  `id` VARCHAR(30) PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `icon` VARCHAR(10) NOT NULL,
  `color` VARCHAR(10) NOT NULL,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB;

-- ---- THREADS ----
CREATE TABLE IF NOT EXISTS `threads` (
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

-- ---- REPLIES ----
CREATE TABLE IF NOT EXISTS `replies` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `thread_id` INT NOT NULL,
  `body` TEXT NOT NULL,
  `author_id` INT NOT NULL,
  `votes` INT DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`thread_id`) REFERENCES `threads`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---- VOTES (prevent duplicates) ----
CREATE TABLE IF NOT EXISTS `votes` (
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

-- ---- CONTACTS ----
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(50) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- SEED DATA
-- =============================================

-- USERS (password = 'pass123' hashed with bcrypt)
INSERT INTO `users` (`id`, `name`, `username`, `password`, `bio`, `avatar_color`) VALUES
(1, 'Jojea Angela Tajanlangit', 'jojea_angela', '$2y$10$gzLeP59RgJYHnrdSMIf/r.JJA5xuQMEhQB.xr6mgfgZdFDKmLgzxC', 'Frontend Developer | Coffee addict ☕', '#6C3BFF,#8B5FFF'),
(2, 'Shana Joy Matillano', 'shana_joy', '$2y$10$gzLeP59RgJYHnrdSMIf/r.JJA5xuQMEhQB.xr6mgfgZdFDKmLgzxC', 'CS Student | Loves to design 🎨', '#FF6B35,#FF9A6C'),
(3, 'Krish Irrele Tianga', 'krish_irrele', '$2y$10$gzLeP59RgJYHnrdSMIf/r.JJA5xuQMEhQB.xr6mgfgZdFDKmLgzxC', 'Backend Dev | Gamer by night 🎮', '#00D9A5,#00B88A'),
(4, 'Christian Mark Luna', 'christian_mark', '$2y$10$gzLeP59RgJYHnrdSMIf/r.JJA5xuQMEhQB.xr6mgfgZdFDKmLgzxC', 'PM | Making sure things ship on time 🚀', '#FF6BFF,#CC44CC'),
(5, 'Keziah Nyxe Rubin', 'keziah_nyxe', '$2y$10$gzLeP59RgJYHnrdSMIf/r.JJA5xuQMEhQB.xr6mgfgZdFDKmLgzxC', 'Full Stack | React enthusiast ⚛️', '#FFB800,#FF9900');

-- CATEGORIES
INSERT INTO `categories` (`id`, `name`, `description`, `icon`, `color`, `sort_order`) VALUES
('tech', 'Technology & Coding', 'Programming, web dev, software tips, and tech discussions.', '💻', '#6C3BFF', 1),
('academics', 'Academics & Study', 'Share notes, ask questions, and help each other pass.', '📚', '#00D9A5', 2),
('gaming', 'Gaming & Esports', 'Game reviews, tournaments, tips and strategies.', '🎮', '#FF6B35', 3),
('campus', 'Campus Life', 'Events, announcements, and life on campus.', '🏫', '#FF6BFF', 4),
('career', 'Career & Internships', 'Job hunting, internship tips, resume advice.', '💼', '#FFB800', 5),
('creative', 'Arts & Creativity', 'Music, design, writing, film, and creative projects.', '🎨', '#FF4757', 6);

-- THREADS
INSERT INTO `threads` (`id`, `category_id`, `title`, `body`, `author_id`, `votes`, `views`, `created_at`) VALUES
(1, 'tech', 'Best resources to learn JavaScript in 2025', 'Hey everyone! I want to start learning JavaScript this semester. What are the best free resources you recommend? I''ve tried W3Schools but want something more interactive.', 1, 14, 203, NOW() - INTERVAL 2 DAY),
(2, 'academics', 'How do you study for multiple exams in one week?', 'Finals week is coming and I have 4 exams back to back. I''m really struggling to organize my schedule. Any tips on time management and study techniques?', 2, 22, 318, NOW() - INTERVAL 1 DAY),
(3, 'gaming', 'Anyone playing Valorant on campus? Looking for teammates', 'Looking for students who play Valorant. I''m Platinum rank and trying to climb. Would be fun to have a campus squad. Drop your IGN below!', 3, 18, 145, NOW() - INTERVAL 5 HOUR),
(4, 'campus', 'Campus fair this Friday — anyone going?', 'The annual campus fair is this Friday from 9am to 4pm. There will be booths from different orgs and some food stalls. See you there!', 4, 9, 87, NOW() - INTERVAL 2 HOUR),
(5, 'career', 'Tips for writing a tech resume with no experience', 'I''m applying for internships but I feel like I don''t have enough experience. How do I make my resume stand out? Should I include personal projects?', 5, 31, 412, NOW() - INTERVAL 8 HOUR),
(6, 'tech', 'PHP vs Node.js — which should I learn first?', 'Our school teaches PHP but I hear Node.js is more in-demand. Should I focus on PHP for school or self-study Node.js on the side?', 1, 25, 276, NOW() - INTERVAL 12 HOUR);

-- REPLIES
INSERT INTO `replies` (`id`, `thread_id`, `body`, `author_id`, `votes`, `created_at`) VALUES
(1, 1, 'The Odin Project is amazing and completely free! I finished their JavaScript curriculum last year and got an internship right after.', 3, 8, NOW() - INTERVAL 20 HOUR),
(2, 1, 'FreeCodeCamp is also great! Their JavaScript Algorithms and Data Structures certification is recognized by many companies.', 5, 5, NOW() - INTERVAL 15 HOUR),
(3, 2, 'I use the Pomodoro technique! 25 min study, 5 min break. Helps a lot with retention especially when switching between subjects.', 4, 12, NOW() - INTERVAL 22 HOUR),
(4, 5, 'Definitely include personal projects! Even a simple CRUD app shows you can build things. GitHub is your best portfolio.', 2, 15, NOW() - INTERVAL 6 HOUR);
