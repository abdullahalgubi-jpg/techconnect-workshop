-- COMP315 workshop schema and sample data. Import into a new, empty MySQL database.
-- Both sample accounts use the password: password

CREATE TABLE `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `registrations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(30) DEFAULT NULL,
    `company` VARCHAR(255) DEFAULT NULL,
    `ticket` VARCHAR(20) NOT NULL,
    `workshops` JSON NOT NULL,
    `comments` TEXT,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `registrations_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
    (1, 'Workshop Demo', 'attendee@example.test', '$2y$10$1r/vfZa5mstlLRWD3YWL9OL8Ie0qHZ93w7vSXAea693gO.fzXzSuu', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (2, 'Second Demo', 'guest@example.test', '$2y$10$M/mDkxzYpOXIXYBGFc5Q6.cl0vP2qdSF8OiJ2P/onmZnb6Fw/ejie', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT INTO `registrations` (
    `user_id`, `name`, `email`, `phone`, `company`, `ticket`, `workshops`, `comments`, `created_at`, `updated_at`
) VALUES
    (1, 'Workshop Demo', 'attendee@example.test', NULL, 'COMP315', 'regular', '["html-css", "javascript"]', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (2, 'Second Demo', 'guest@example.test', NULL, NULL, 'early', '["python"]', 'Interested in the beginner session.', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
