-- ==============================================================================
-- SHREE SAADHANA GROUP OF COMPANIES — MYSQL DATABASE SCHEMA
-- Compatible with MySQL 8.0+ / MariaDB 10.4+ (cPanel phpMyAdmin ready)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `shree_saadhana_db`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `shree_saadhana_db`;

CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference_code` VARCHAR(32) NOT NULL,
  `category` VARCHAR(64) NOT NULL,
  `full_name` VARCHAR(160) NOT NULL,
  `company_name` VARCHAR(180) DEFAULT NULL,
  `email` VARCHAR(190) NOT NULL,
  `phone` VARCHAR(40) DEFAULT NULL,
  `subject` VARCHAR(220) NOT NULL,
  `message` TEXT NOT NULL,
  `source_page` VARCHAR(255) DEFAULT '/',
  `delivery_status` ENUM('sent', 'smtp_unconfigured', 'smtp_failed') NOT NULL DEFAULT 'smtp_unconfigured',
  `ip_hash` CHAR(64) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_reference_code` (`reference_code`),
  KEY `idx_category_created` (`category`, `created_at`),
  KEY `idx_delivery_status` (`delivery_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
