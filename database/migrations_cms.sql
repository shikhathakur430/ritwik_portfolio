-- ==========================================================================
-- Incremental CMS Migration for existing `ritwik_porfolio` MySQL database
-- Note: includes/schema.php also checks INFORMATION_SCHEMA automatically.
-- ==========================================================================

USE `ritwik_porfolio`;

-- Expand enquiries status enum to support full lead pipeline
ALTER TABLE `enquiries`
  MODIFY COLUMN `status` ENUM('New', 'Contacted', 'Qualified', 'Converted', 'Closed', 'Resolved') NOT NULL DEFAULT 'New';

-- Additional CMS fields on blogs
ALTER TABLE `blogs`
  ADD COLUMN IF NOT EXISTS `faq_heading` VARCHAR(180) DEFAULT 'FAQs' AFTER `content_html`,
  ADD COLUMN IF NOT EXISTS `faqs_json` LONGTEXT DEFAULT NULL AFTER `faq_heading`,
  ADD COLUMN IF NOT EXISTS `after_faq_html` LONGTEXT DEFAULT NULL AFTER `faqs_json`,
  ADD COLUMN IF NOT EXISTS `focus_keyword` VARCHAR(180) DEFAULT NULL AFTER `meta_description`,
  ADD COLUMN IF NOT EXISTS `canonical_url` VARCHAR(500) DEFAULT NULL AFTER `focus_keyword`,
  ADD COLUMN IF NOT EXISTS `og_title` VARCHAR(255) DEFAULT NULL AFTER `canonical_url`,
  ADD COLUMN IF NOT EXISTS `og_description` VARCHAR(320) DEFAULT NULL AFTER `og_title`,
  ADD COLUMN IF NOT EXISTS `og_image` VARCHAR(500) DEFAULT NULL AFTER `og_description`,
  ADD COLUMN IF NOT EXISTS `publish_time` TIME DEFAULT '10:00:00' AFTER `publish_date`,
  ADD COLUMN IF NOT EXISTS `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`;

-- Additional structured CMS fields on case_studies
ALTER TABLE `case_studies`
  ADD COLUMN IF NOT EXISTS `meta_badge` VARCHAR(255) DEFAULT NULL AFTER `key_results`,
  ADD COLUMN IF NOT EXISTS `top_action_text` VARCHAR(150) DEFAULT NULL AFTER `image_alt`,
  ADD COLUMN IF NOT EXISTS `top_action_url` VARCHAR(500) DEFAULT NULL AFTER `top_action_text`,
  ADD COLUMN IF NOT EXISTS `lead_intro_html` LONGTEXT DEFAULT NULL AFTER `top_action_url`,
  ADD COLUMN IF NOT EXISTS `metrics_json` TEXT DEFAULT NULL AFTER `lead_intro_html`,
  ADD COLUMN IF NOT EXISTS `challenge_html` LONGTEXT DEFAULT NULL AFTER `overview_html`,
  ADD COLUMN IF NOT EXISTS `approach_html` LONGTEXT DEFAULT NULL AFTER `challenge_html`,
  ADD COLUMN IF NOT EXISTS `implemented_html` LONGTEXT DEFAULT NULL AFTER `approach_html`,
  ADD COLUMN IF NOT EXISTS `results_html` LONGTEXT DEFAULT NULL AFTER `implemented_html`,
  ADD COLUMN IF NOT EXISTS `takeaways_html` LONGTEXT DEFAULT NULL AFTER `results_html`,
  ADD COLUMN IF NOT EXISTS `faqs_json` LONGTEXT DEFAULT NULL AFTER `takeaways_html`,
  ADD COLUMN IF NOT EXISTS `cta_heading` VARCHAR(255) DEFAULT NULL AFTER `faqs_json`,
  ADD COLUMN IF NOT EXISTS `cta_text` TEXT DEFAULT NULL AFTER `cta_heading`,
  ADD COLUMN IF NOT EXISTS `cta_btn_text` VARCHAR(150) DEFAULT NULL AFTER `cta_text`,
  ADD COLUMN IF NOT EXISTS `cta_btn_url` VARCHAR(500) DEFAULT NULL AFTER `cta_btn_text`,
  ADD COLUMN IF NOT EXISTS `seo_title` VARCHAR(255) DEFAULT NULL AFTER `cta_btn_url`,
  ADD COLUMN IF NOT EXISTS `meta_description` VARCHAR(320) DEFAULT NULL AFTER `seo_title`,
  ADD COLUMN IF NOT EXISTS `focus_keyword` VARCHAR(180) DEFAULT NULL AFTER `meta_description`,
  ADD COLUMN IF NOT EXISTS `canonical_url` VARCHAR(500) DEFAULT NULL AFTER `focus_keyword`,
  ADD COLUMN IF NOT EXISTS `og_title` VARCHAR(255) DEFAULT NULL AFTER `canonical_url`,
  ADD COLUMN IF NOT EXISTS `og_description` VARCHAR(320) DEFAULT NULL AFTER `og_title`,
  ADD COLUMN IF NOT EXISTS `og_image` VARCHAR(500) DEFAULT NULL AFTER `og_description`,
  ADD COLUMN IF NOT EXISTS `publish_time` TIME DEFAULT '10:00:00' AFTER `publish_date`,
  ADD COLUMN IF NOT EXISTS `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`;

CREATE TABLE IF NOT EXISTS `admin_users` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `media_files` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `internal_links` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
