SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `posts` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`        VARCHAR(255) NOT NULL,
    `slug`         VARCHAR(255) NOT NULL,
    `description`  TEXT                 DEFAULT NULL,
    `content`      LONGTEXT             DEFAULT NULL,
    `image`        VARCHAR(512)         DEFAULT NULL,
    `views`        INT UNSIGNED NOT NULL DEFAULT 0,
    `published_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `posts_slug_unique` (`slug`),
    KEY `posts_published_at_index` (`published_at`),
    KEY `posts_views_index` (`views`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
