-- ============================================================================
-- PEKA (Partai Ekonomi Kerakyatan) - Database Schema (MySQL 8.0+ / MariaDB)
-- Slogan: "Rakyat Berdaya, Ekonomi Berjaya."
-- Generated for Laravel CRUD Company Profile, Portal Berita & Ruang Aspirasi
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `peka_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `peka_db`;

-- 1. Tabel Admin / Pengelola Konten (users)
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(30) NOT NULL DEFAULT 'editor' COMMENT 'super_admin | editor',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel Profil & Konten Partai (site_profiles)
CREATE TABLE `site_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(100) NOT NULL COMMENT 'who_are_we, ideology, vision, mission, focus, closing_cta, ruang_peka',
  `eyebrow` VARCHAR(120) NULL DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `subtitle` VARCHAR(255) NULL DEFAULT NULL,
  `content` TEXT NOT NULL,
  `items` JSON NULL DEFAULT NULL COMMENT 'Daftar poin misi atau highlight terstruktur',
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_profiles_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Program Gerakan PEKA (programs)
CREATE TABLE `programs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL COMMENT 'PEKA Digitalisasi, PEKA Market, PEKA Edukasi, PEKA Connect',
  `slug` VARCHAR(160) NOT NULL,
  `badge` VARCHAR(80) NULL DEFAULT NULL,
  `tagline` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `benefits` JSON NULL DEFAULT NULL,
  `target_audience` VARCHAR(255) NULL DEFAULT NULL,
  `icon` VARCHAR(60) NOT NULL DEFAULT 'sparkles',
  `accent_color` VARCHAR(20) NOT NULL DEFAULT 'blue',
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `programs_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel Portal Berita & Pusat Informasi (posts)
CREATE TABLE `posts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `category` VARCHAR(80) NOT NULL COMMENT 'Berita Partai | Kisah UMKM | Edukasi Bisnis | Agenda & Aksi | Kebijakan Ekonomi',
  `excerpt` TEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `cover_image` VARCHAR(255) NULL DEFAULT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'draft' COMMENT 'draft | published',
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `published_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`),
  KEY `posts_category_index` (`category`),
  KEY `posts_status_index` (`status`),
  KEY `posts_published_at_index` (`published_at`),
  CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel RUANG PEKA - Aspirasi & Aksi Publik (aspirations)
CREATE TABLE `aspirations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sender_name` VARCHAR(120) NOT NULL,
  `business_name` VARCHAR(150) NULL DEFAULT NULL,
  `business_type` VARCHAR(60) NOT NULL DEFAULT 'Pelaku UMKM',
  `city` VARCHAR(100) NOT NULL,
  `contact_whatsapp` VARCHAR(30) NULL DEFAULT NULL,
  `category` VARCHAR(80) NOT NULL COMMENT 'Akses Pasar | Digitalisasi | Permodalan | Edukasi & Mentoring | Regulasi UMKM | Kolaborasi',
  `title` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'baru' COMMENT 'baru | ditinjau | dalam_aksi | selesai',
  `admin_response` TEXT NULL DEFAULT NULL,
  `upvotes` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_public` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aspirations_category_index` (`category`),
  KEY `aspirations_status_index` (`status`),
  KEY `aspirations_is_public_index` (`is_public`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel Direktori & Mitra UMKM (umkm_partners)
CREATE TABLE `umkm_partners` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `program_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `business_name` VARCHAR(150) NOT NULL,
  `owner_name` VARCHAR(120) NOT NULL,
  `business_scale` VARCHAR(40) NOT NULL DEFAULT 'UMKM Mikro/Kecil' COMMENT 'Perintis Usaha | UMKM Mikro/Kecil | Pengusaha Komersial',
  `sector` VARCHAR(80) NOT NULL,
  `city` VARCHAR(100) NOT NULL,
  `whatsapp` VARCHAR(30) NOT NULL,
  `instagram_or_web` VARCHAR(150) NULL DEFAULT NULL,
  `description` TEXT NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'pending' COMMENT 'pending | verified | featured',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `umkm_partners_sector_index` (`sector`),
  KEY `umkm_partners_status_index` (`status`),
  CONSTRAINT `umkm_partners_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabel Agenda & Pelatihan UMKM (events)
CREATE TABLE `events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `program_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `event_type` VARCHAR(60) NOT NULL,
  `location` VARCHAR(200) NOT NULL,
  `event_date` DATETIME NOT NULL,
  `quota` INT UNSIGNED NULL DEFAULT NULL,
  `description` TEXT NOT NULL,
  `registration_link` VARCHAR(255) NULL DEFAULT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_slug_unique` (`slug`),
  KEY `events_event_date_index` (`event_date`),
  KEY `events_is_published_index` (`is_published`),
  CONSTRAINT `events_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
