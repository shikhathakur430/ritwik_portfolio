<?php
/**
 * Idempotent MySQL Schema Bootstrapper
 * Inspects INFORMATION_SCHEMA before creating missing tables or adding missing columns,
 * so existing data and tables are never dropped or overwritten.
 */

function ensureCmsSchema(PDO $pdo): void
{
    static $verified = false;
    if ($verified) {
        return;
    }

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `enquiries` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(150) NOT NULL,
            `email` VARCHAR(190) NOT NULL,
            `phone` VARCHAR(40) DEFAULT NULL,
            `service` VARCHAR(150) DEFAULT NULL,
            `website_type` VARCHAR(150) DEFAULT NULL,
            `budget` VARCHAR(100) DEFAULT NULL,
            `message` TEXT DEFAULT NULL,
            `source_form` VARCHAR(50) NOT NULL DEFAULT 'main',
            `page_url` VARCHAR(255) DEFAULT NULL,
            `status` ENUM('New', 'Contacted', 'Qualified', 'Converted', 'Closed', 'Resolved') NOT NULL DEFAULT 'New',
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_enquiries_status` (`status`),
            KEY `idx_enquiries_created` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `blog_categories` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(120) NOT NULL,
            `slug` VARCHAR(140) NOT NULL,
            `description` TEXT DEFAULT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_category_slug` (`slug`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `blogs` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `title` VARCHAR(255) NOT NULL,
            `slug` VARCHAR(255) NOT NULL,
            `category_id` INT UNSIGNED DEFAULT NULL,
            `featured_image` VARCHAR(500) DEFAULT NULL,
            `image_alt` VARCHAR(255) DEFAULT NULL,
            `short_description` TEXT DEFAULT NULL,
            `content_html` LONGTEXT DEFAULT NULL,
            `faq_heading` VARCHAR(180) DEFAULT 'FAQs',
            `faqs_json` LONGTEXT DEFAULT NULL,
            `after_faq_html` LONGTEXT DEFAULT NULL,
            `seo_title` VARCHAR(255) DEFAULT NULL,
            `meta_description` VARCHAR(320) DEFAULT NULL,
            `focus_keyword` VARCHAR(180) DEFAULT NULL,
            `canonical_url` VARCHAR(500) DEFAULT NULL,
            `og_title` VARCHAR(255) DEFAULT NULL,
            `og_description` VARCHAR(320) DEFAULT NULL,
            `og_image` VARCHAR(500) DEFAULT NULL,
            `status` ENUM('Draft', 'Published', 'Scheduled') NOT NULL DEFAULT 'Draft',
            `publish_date` DATE DEFAULT NULL,
            `publish_time` TIME DEFAULT '10:00:00',
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `deleted_at` TIMESTAMP NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_blog_slug` (`slug`),
            KEY `idx_blogs_status` (`status`),
            KEY `idx_blogs_deleted` (`deleted_at`),
            CONSTRAINT `fk_blog_category` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `case_studies` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `title` VARCHAR(255) NOT NULL,
            `slug` VARCHAR(255) NOT NULL,
            `industry` VARCHAR(150) DEFAULT NULL,
            `service` VARCHAR(150) DEFAULT NULL,
            `key_results` VARCHAR(255) DEFAULT NULL,
            `meta_badge` VARCHAR(255) DEFAULT NULL,
            `featured_image` VARCHAR(500) DEFAULT NULL,
            `image_alt` VARCHAR(255) DEFAULT NULL,
            `top_action_text` VARCHAR(150) DEFAULT NULL,
            `top_action_url` VARCHAR(500) DEFAULT NULL,
            `lead_intro_html` LONGTEXT DEFAULT NULL,
            `metrics_json` TEXT DEFAULT NULL,
            `overview_html` LONGTEXT DEFAULT NULL,
            `challenge_html` LONGTEXT DEFAULT NULL,
            `approach_html` LONGTEXT DEFAULT NULL,
            `implemented_html` LONGTEXT DEFAULT NULL,
            `results_html` LONGTEXT DEFAULT NULL,
            `takeaways_html` LONGTEXT DEFAULT NULL,
            `faqs_json` LONGTEXT DEFAULT NULL,
            `cta_heading` VARCHAR(255) DEFAULT NULL,
            `cta_text` TEXT DEFAULT NULL,
            `cta_btn_text` VARCHAR(150) DEFAULT NULL,
            `cta_btn_url` VARCHAR(500) DEFAULT NULL,
            `seo_title` VARCHAR(255) DEFAULT NULL,
            `meta_description` VARCHAR(320) DEFAULT NULL,
            `focus_keyword` VARCHAR(180) DEFAULT NULL,
            `canonical_url` VARCHAR(500) DEFAULT NULL,
            `og_title` VARCHAR(255) DEFAULT NULL,
            `og_description` VARCHAR(320) DEFAULT NULL,
            `og_image` VARCHAR(500) DEFAULT NULL,
            `status` ENUM('Draft', 'Published', 'Scheduled') NOT NULL DEFAULT 'Draft',
            `publish_date` DATE DEFAULT NULL,
            `publish_time` TIME DEFAULT '10:00:00',
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `deleted_at` TIMESTAMP NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_case_slug` (`slug`),
            KEY `idx_cases_status` (`status`),
            KEY `idx_cases_deleted` (`deleted_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `admin_users` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `username` VARCHAR(80) NOT NULL,
            `email` VARCHAR(190) NOT NULL,
            `full_name` VARCHAR(150) NOT NULL,
            `role_title` VARCHAR(150) NOT NULL DEFAULT 'Site Administrator',
            `bio` TEXT DEFAULT NULL,
            `avatar_path` VARCHAR(500) DEFAULT 'assets/images/about-developer.jpg',
            `password_hash` VARCHAR(255) NOT NULL,
            `rows_per_page` SMALLINT UNSIGNED NOT NULL DEFAULT 10,
            `last_login_at` TIMESTAMP NULL DEFAULT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_admin_username` (`username`),
            UNIQUE KEY `uk_admin_email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `media_files` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `filename` VARCHAR(255) NOT NULL,
            `original_name` VARCHAR(255) NOT NULL,
            `file_path` VARCHAR(500) NOT NULL,
            `mime_type` VARCHAR(100) NOT NULL,
            `file_ext` VARCHAR(20) NOT NULL,
            `file_size_bytes` INT UNSIGNED NOT NULL DEFAULT 0,
            `width` INT UNSIGNED DEFAULT NULL,
            `height` INT UNSIGNED DEFAULT NULL,
            `alt_text` VARCHAR(255) DEFAULT NULL,
            `deleted_at` TIMESTAMP NULL DEFAULT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_media_deleted` (`deleted_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `internal_links` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `source_type` VARCHAR(60) NOT NULL,
            `source_page` VARCHAR(255) NOT NULL,
            `target_type` VARCHAR(60) NOT NULL,
            `target_page` VARCHAR(255) NOT NULL,
            `anchor_text` VARCHAR(255) NOT NULL,
            `status` ENUM('Active', 'Suggested') NOT NULL DEFAULT 'Active',
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `site_settings` (
            `setting_key` VARCHAR(100) NOT NULL,
            `setting_value` TEXT DEFAULT NULL,
            `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`setting_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    // Upgrade pre-existing tables without dropping data
    $addColumnsIfMissing = function (string $table, array $columns) use ($pdo): void {
        $stmt = $pdo->prepare(
            'SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?'
        );
        $stmt->execute([$table]);
        $existing = array_flip($stmt->fetchAll(PDO::FETCH_COLUMN));

        foreach ($columns as $col => $definition) {
            if (!isset($existing[$col])) {
                $pdo->exec(sprintf('ALTER TABLE `%s` ADD COLUMN `%s` %s', $table, $col, $definition));
            }
        }
    };

    $addColumnsIfMissing('blogs', [
        'faq_heading'      => "VARCHAR(180) DEFAULT 'FAQs' AFTER `content_html`",
        'faqs_json'        => 'LONGTEXT DEFAULT NULL AFTER `faq_heading`',
        'after_faq_html'   => 'LONGTEXT DEFAULT NULL AFTER `faqs_json`',
        'focus_keyword'    => 'VARCHAR(180) DEFAULT NULL AFTER `meta_description`',
        'canonical_url'    => 'VARCHAR(500) DEFAULT NULL AFTER `focus_keyword`',
        'og_title'         => 'VARCHAR(255) DEFAULT NULL AFTER `canonical_url`',
        'og_description'   => 'VARCHAR(320) DEFAULT NULL AFTER `og_title`',
        'og_image'         => 'VARCHAR(500) DEFAULT NULL AFTER `og_description`',
        'publish_time'     => "TIME DEFAULT '10:00:00' AFTER `publish_date`",
        'deleted_at'       => 'TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`',
    ]);

    $addColumnsIfMissing('case_studies', [
        'meta_badge'       => 'VARCHAR(255) DEFAULT NULL AFTER `key_results`',
        'top_action_text'  => 'VARCHAR(150) DEFAULT NULL AFTER `image_alt`',
        'top_action_url'   => 'VARCHAR(500) DEFAULT NULL AFTER `top_action_text`',
        'lead_intro_html'  => 'LONGTEXT DEFAULT NULL AFTER `top_action_url`',
        'metrics_json'     => 'TEXT DEFAULT NULL AFTER `lead_intro_html`',
        'challenge_html'   => 'LONGTEXT DEFAULT NULL AFTER `overview_html`',
        'approach_html'    => 'LONGTEXT DEFAULT NULL AFTER `challenge_html`',
        'implemented_html' => 'LONGTEXT DEFAULT NULL AFTER `approach_html`',
        'results_html'     => 'LONGTEXT DEFAULT NULL AFTER `implemented_html`',
        'takeaways_html'   => 'LONGTEXT DEFAULT NULL AFTER `results_html`',
        'faqs_json'        => 'LONGTEXT DEFAULT NULL AFTER `takeaways_html`',
        'cta_heading'      => 'VARCHAR(255) DEFAULT NULL AFTER `faqs_json`',
        'cta_text'         => 'TEXT DEFAULT NULL AFTER `cta_heading`',
        'cta_btn_text'     => 'VARCHAR(150) DEFAULT NULL AFTER `cta_text`',
        'cta_btn_url'      => 'VARCHAR(500) DEFAULT NULL AFTER `cta_btn_text`',
        'seo_title'        => 'VARCHAR(255) DEFAULT NULL AFTER `cta_btn_url`',
        'meta_description' => 'VARCHAR(320) DEFAULT NULL AFTER `seo_title`',
        'focus_keyword'    => 'VARCHAR(180) DEFAULT NULL AFTER `meta_description`',
        'canonical_url'    => 'VARCHAR(500) DEFAULT NULL AFTER `focus_keyword`',
        'og_title'         => 'VARCHAR(255) DEFAULT NULL AFTER `canonical_url`',
        'og_description'   => 'VARCHAR(320) DEFAULT NULL AFTER `og_title`',
        'og_image'         => 'VARCHAR(500) DEFAULT NULL AFTER `og_description`',
        'publish_time'     => "TIME DEFAULT '10:00:00' AFTER `publish_date`",
        'deleted_at'       => 'TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`',
    ]);

    // Ensure enquiries status enum includes Qualified / Converted / Closed
    $colStmt = $pdo->prepare(
        "SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'enquiries' AND COLUMN_NAME = 'status'"
    );
    $colStmt->execute();
    $colType = (string) $colStmt->fetchColumn();
    if ($colType !== '' && strpos($colType, 'Qualified') === false) {
        $pdo->exec(
            "ALTER TABLE `enquiries` MODIFY COLUMN `status` ENUM('New', 'Contacted', 'Qualified', 'Converted', 'Closed', 'Resolved') NOT NULL DEFAULT 'New'"
        );
    }

    $verified = true;
}
