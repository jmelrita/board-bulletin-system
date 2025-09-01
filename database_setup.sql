-- board Database Setup for XAMPP
-- Import this file into phpMyAdmin or run in MySQL

-- Create database
CREATE DATABASE IF NOT EXISTS `board` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `board`;

-- Create posts table
CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL COMMENT 'Author name',
  `subject` varchar(255) NOT NULL COMMENT 'Post subject/title',
  `message` text NOT NULL COMMENT 'Post content/message',
  `file_name` varchar(255) DEFAULT NULL COMMENT 'Original filename',
  `file_path` varchar(255) DEFAULT NULL COMMENT 'Stored file path',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `posts_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create migrations table (Laravel requirement)
CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert migration records
INSERT INTO `migrations` (`migration`, `batch`) VALUES
('2014_10_12_000000_create_users_table', 1),
('2014_10_12_100000_create_password_reset_tokens_table', 1),
('2019_08_19_000000_create_failed_jobs_table', 1),
('2019_12_14_000001_create_personal_access_tokens_table', 1),
('2025_07_31_055449_create_posts_table', 1);

-- Insert sample data
INSERT INTO `posts` (`name`, `subject`, `message`, `file_name`, `file_path`, `created_at`, `updated_at`) VALUES
('John Doe', 'Welcome to our Bulletin System', 'This is the first post in our new Bulletin system. We are excited to share our thoughts and ideas with you. This system allows users to create, read, update, and delete posts with file attachments.', NULL, NULL, NOW(), NOW()),
('Jane Smith', 'Laravel Development Tips', 'Laravel is a powerful PHP framework that makes web development enjoyable and creative. Here are some tips for getting started with Laravel development. Always use migrations for database changes, utilize Eloquent ORM for database operations, and follow the MVC pattern.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 2 HOUR), DATE_SUB(NOW(), INTERVAL 2 HOUR)),
('Mike Johnson', 'File Upload Best Practices', 'When implementing file uploads in web applications, security should be your top priority. Always validate file types, limit file sizes, and store files outside the web root when possible. Use unique filenames to prevent conflicts.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 5 HOUR), DATE_SUB(NOW(), INTERVAL 5 HOUR)),
('Sarah Wilson', 'Database Design Principles', 'Good database design is crucial for application performance and maintainability. Follow normalization rules, use appropriate data types, create proper indexes, and always backup your data regularly.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
('David Brown', 'Web Security Fundamentals', 'Web security is not optional in today\'s digital world. Implement proper authentication, use HTTPS, validate all inputs, protect against SQL injection, and keep your dependencies updated.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY)),
('Emily Davis', 'User Experience Design', 'Creating intuitive user interfaces is an art and science. Focus on user needs, keep designs simple and clean, provide clear navigation, and always test with real users.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 3 DAY), DATE_SUB(NOW(), INTERVAL 3 DAY)),
('Robert Taylor', 'API Development Guidelines', 'RESTful APIs should be consistent, well-documented, and follow standard HTTP methods. Use proper status codes, implement rate limiting, and provide clear error messages.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 4 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY)),
('Lisa Anderson', 'Testing Your Applications', 'Testing is essential for maintaining code quality. Write unit tests for individual functions, integration tests for component interactions, and end-to-end tests for user workflows.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY)),
('Chris Martinez', 'Performance Optimization', 'Application performance affects user experience and business success. Optimize database queries, use caching strategies, minimize HTTP requests, and compress assets.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 6 DAY), DATE_SUB(NOW(), INTERVAL 6 DAY)),
('Amanda White', 'Version Control with Git', 'Git is an essential tool for developers. Use meaningful commit messages, create feature branches, review code before merging, and maintain a clean commit history.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 7 DAY), DATE_SUB(NOW(), INTERVAL 7 DAY)),
('Kevin Lee', 'Deployment Strategies', 'Deploying applications safely requires planning and automation. Use staging environments, implement CI/CD pipelines, monitor application health, and have rollback plans ready.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 8 DAY), DATE_SUB(NOW(), INTERVAL 8 DAY)),
('Rachel Green', 'Code Documentation', 'Good documentation saves time and reduces confusion. Write clear comments, maintain README files, document APIs thoroughly, and keep documentation up to date.', NULL, NULL, DATE_SUB(NOW(), INTERVAL 9 DAY), DATE_SUB(NOW(), INTERVAL 9 DAY));

-- Create users table (Laravel requirement, even if not used)
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create password_reset_tokens table (Laravel requirement)
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create failed_jobs table (Laravel requirement)
CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create personal_access_tokens table (Laravel requirement)
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

