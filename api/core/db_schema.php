<?php
/**
 * MithraAds.com - Phase 1 Database Schema Reconciler & Seeder
 * Reconciles existing tables without breaking live website or mobile apps.
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/india_locations_seed.php';

define('PHASE1_SCHEMA_VERSION', '1.1.0');

function hasDbColumn(PDO $pdo, string $table, string $column): bool {
    $stmt = $pdo->prepare("SHOW COLUMNS FROM `{$table}` LIKE ?");
    $stmt->execute([$column]);
    return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
}

function safeAddColumn(PDO $pdo, string $table, string $column, string $definition): void {
    try {
        if (!hasDbColumn($pdo, $table, $column)) {
            $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
        }
    } catch (Exception $e) {
        error_log("Column migration skipped ({$table}.{$column}): " . $e->getMessage());
    }
}

function ensurePhase1Schema(PDO $pdo, bool $force = false): array {
    $lockFile = DATA_DIR . '/.phase1_schema_' . PHASE1_SCHEMA_VERSION . '.lock';
    if (!$force && file_exists($lockFile)) {
        return ['migrated' => false, 'cached' => true, 'version' => PHASE1_SCHEMA_VERSION];
    }

    $log = [];

    // 1. Reconcile / Create core Users & User Profiles (reuses existing users if already created)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id` VARCHAR(64) PRIMARY KEY,
        `name` VARCHAR(150) NOT NULL DEFAULT 'User',
        `email` VARCHAR(150) DEFAULT NULL,
        `phone` VARCHAR(32) DEFAULT NULL,
        `auth_reference` VARCHAR(150) DEFAULT NULL,
        `password_hash` VARCHAR(255) DEFAULT NULL,
        `account_status` VARCHAR(30) NOT NULL DEFAULT 'active',
        `email_verified_at` DATETIME DEFAULT NULL,
        `phone_verified_at` DATETIME DEFAULT NULL,
        `last_active_at` DATETIME DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        `deleted_at` DATETIME DEFAULT NULL,
        INDEX `idx_users_status` (`account_status`),
        INDEX `idx_users_email` (`email`),
        INDEX `idx_users_phone` (`phone`),
        INDEX `idx_users_created` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    safeAddColumn($pdo, 'users', 'auth_reference', "VARCHAR(150) DEFAULT NULL");
    safeAddColumn($pdo, 'users', 'password_hash', "VARCHAR(255) DEFAULT NULL");
    safeAddColumn($pdo, 'users', 'account_status', "VARCHAR(30) NOT NULL DEFAULT 'active'");
    safeAddColumn($pdo, 'users', 'email_verified_at', "DATETIME DEFAULT NULL");
    safeAddColumn($pdo, 'users', 'phone_verified_at', "DATETIME DEFAULT NULL");
    safeAddColumn($pdo, 'users', 'last_active_at', "DATETIME DEFAULT NULL");
    safeAddColumn($pdo, 'users', 'deleted_at', "DATETIME DEFAULT NULL");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `user_profiles` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` VARCHAR(64) NOT NULL UNIQUE,
        `profile_image` VARCHAR(500) DEFAULT NULL,
        `state_id` INT DEFAULT NULL,
        `district_id` INT DEFAULT NULL,
        `city_id` INT DEFAULT NULL,
        `locality` VARCHAR(150) DEFAULT NULL,
        `additional_profile_data` JSON DEFAULT NULL,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX `idx_up_loc` (`state_id`, `district_id`, `city_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // 2. Reconcile existing `properties` table cleanly (add Enterprise Moderation + Location fields)
    safeAddColumn($pdo, 'properties', 'category_id', "VARCHAR(64) DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'subcategory_id', "VARCHAR(64) DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'subcategory', "VARCHAR(100) DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'state_id', "INT DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'district_id', "INT DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'city_id', "INT DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'locality_id', "INT DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'locality', "VARCHAR(150) DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'video_url', "VARCHAR(500) DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'promotion_type', "VARCHAR(40) NOT NULL DEFAULT 'free'");
    safeAddColumn($pdo, 'properties', 'moderation_status', "VARCHAR(40) NOT NULL DEFAULT 'active'");
    safeAddColumn($pdo, 'properties', 'approval_method', "VARCHAR(20) NOT NULL DEFAULT 'manual'");
    safeAddColumn($pdo, 'properties', 'assigned_staff_id', "VARCHAR(64) DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'approved_by', "VARCHAR(64) DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'approved_at', "DATETIME DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'rejection_reason', "TEXT DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'risk_score', "INT NOT NULL DEFAULT 0");
    safeAddColumn($pdo, 'properties', 'reported_count', "INT NOT NULL DEFAULT 0");
    safeAddColumn($pdo, 'properties', 'expiry_at', "DATETIME DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'deleted_at', "DATETIME DEFAULT NULL");
    safeAddColumn($pdo, 'properties', 'user_id', "VARCHAR(64) DEFAULT NULL");

    try {
        $pdo->exec("UPDATE `properties` SET `moderation_status` = LOWER(COALESCE(`status`, 'active')) WHERE `moderation_status` = 'active' AND LOWER(COALESCE(`status`, 'active')) != 'active'");
        $pdo->exec("UPDATE `properties` SET `promotion_type` = 'featured' WHERE `isFeatured` = 1 AND `promotion_type` = 'free'");
        $pdo->exec("UPDATE `properties` SET `promotion_type` = 'premium' WHERE `isPremium` = 1 AND `promotion_type` = 'free'");
    } catch (Exception $e) {}

    // Supporting Ad tables
    $pdo->exec("CREATE TABLE IF NOT EXISTS `ad_media` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `ad_id` VARCHAR(64) NOT NULL,
        `media_type` VARCHAR(20) NOT NULL DEFAULT 'image',
        `media_url` VARCHAR(600) NOT NULL,
        `display_order` INT NOT NULL DEFAULT 0,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_am_ad` (`ad_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `ad_custom_values` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `ad_id` VARCHAR(64) NOT NULL,
        `custom_field_id` VARCHAR(64) NOT NULL,
        `value` TEXT,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY `uq_ad_field` (`ad_id`, `custom_field_id`),
        INDEX `idx_acv_ad` (`ad_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `ad_status_history` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `ad_id` VARCHAR(64) NOT NULL,
        `old_status` VARCHAR(40) DEFAULT NULL,
        `new_status` VARCHAR(40) NOT NULL,
        `reason` TEXT DEFAULT NULL,
        `changed_by` VARCHAR(64) DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_ash_ad` (`ad_id`),
        INDEX `idx_ash_created` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `ad_moderation_logs` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `ad_id` VARCHAR(64) NOT NULL,
        `moderator_id` VARCHAR(64) DEFAULT NULL,
        `decision` VARCHAR(40) NOT NULL,
        `approval_method` VARCHAR(20) NOT NULL DEFAULT 'manual',
        `reason` TEXT DEFAULT NULL,
        `notes` TEXT DEFAULT NULL,
        `risk_score` INT NOT NULL DEFAULT 0,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_aml_ad` (`ad_id`),
        INDEX `idx_aml_mod` (`moderator_id`),
        INDEX `idx_aml_created` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `ad_views` (
        `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
        `ad_id` VARCHAR(64) NOT NULL,
        `user_id` VARCHAR(64) DEFAULT NULL,
        `session_reference` VARCHAR(100) DEFAULT NULL,
        `viewed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_av_ad` (`ad_id`),
        INDEX `idx_av_time` (`viewed_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // 3. Dynamic Categories & Custom Fields
    $pdo->exec("CREATE TABLE IF NOT EXISTS `categories` (
        `id` VARCHAR(64) PRIMARY KEY,
        `parent_id` VARCHAR(64) DEFAULT NULL,
        `name` VARCHAR(150) NOT NULL,
        `name_ta` VARCHAR(150) DEFAULT NULL,
        `slug` VARCHAR(150) NOT NULL UNIQUE,
        `description` TEXT DEFAULT NULL,
        `badge` VARCHAR(255) DEFAULT NULL,
        `icon` VARCHAR(32) DEFAULT '📁',
        `image` VARCHAR(500) DEFAULT NULL,
        `seo_title` VARCHAR(255) DEFAULT NULL,
        `seo_description` TEXT DEFAULT NULL,
        `display_order` INT NOT NULL DEFAULT 0,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX `idx_cat_parent` (`parent_id`),
        INDEX `idx_cat_order` (`display_order`, `is_active`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `category_custom_fields` (
        `id` VARCHAR(64) PRIMARY KEY,
        `category_id` VARCHAR(64) NOT NULL,
        `field_name` VARCHAR(100) NOT NULL,
        `field_label` VARCHAR(150) NOT NULL,
        `field_type` VARCHAR(30) NOT NULL DEFAULT 'text',
        `options_json` JSON DEFAULT NULL,
        `placeholder` VARCHAR(200) DEFAULT NULL,
        `default_value` VARCHAR(255) DEFAULT NULL,
        `is_required` TINYINT(1) NOT NULL DEFAULT 0,
        `is_searchable` TINYINT(1) NOT NULL DEFAULT 0,
        `is_filterable` TINYINT(1) NOT NULL DEFAULT 0,
        `validation_json` JSON DEFAULT NULL,
        `display_order` INT NOT NULL DEFAULT 0,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY `uq_cat_field` (`category_id`, `field_name`),
        INDEX `idx_ccf_cat` (`category_id`, `display_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // 4. India Locations Hierarchy
    $pdo->exec("CREATE TABLE IF NOT EXISTS `countries` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL UNIQUE,
        `iso_code` VARCHAR(10) NOT NULL UNIQUE,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `states` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `country_id` INT NOT NULL,
        `name` VARCHAR(120) NOT NULL,
        `code` VARCHAR(16) NOT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        UNIQUE KEY `uq_state_country` (`country_id`, `name`),
        INDEX `idx_state_code` (`code`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `districts` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `state_id` INT NOT NULL,
        `name` VARCHAR(120) NOT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        UNIQUE KEY `uq_district_state` (`state_id`, `name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `cities` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `district_id` INT NOT NULL,
        `name` VARCHAR(120) NOT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        UNIQUE KEY `uq_city_district` (`district_id`, `name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `localities` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `city_id` INT NOT NULL,
        `name` VARCHAR(150) NOT NULL,
        `postal_code` VARCHAR(16) DEFAULT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        UNIQUE KEY `uq_loc_city` (`city_id`, `name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // 5. Staff, Departments, Designations, Roles, Permissions & Sessions
    $pdo->exec("CREATE TABLE IF NOT EXISTS `departments` (
        `id` VARCHAR(64) PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL UNIQUE,
        `description` VARCHAR(255) DEFAULT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `designations` (
        `id` VARCHAR(64) PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL UNIQUE,
        `description` VARCHAR(255) DEFAULT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `roles` (
        `id` VARCHAR(64) PRIMARY KEY,
        `role_key` VARCHAR(64) NOT NULL UNIQUE,
        `role_name` VARCHAR(100) NOT NULL,
        `description` VARCHAR(255) DEFAULT NULL,
        `is_system_role` TINYINT(1) NOT NULL DEFAULT 0,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `permissions` (
        `id` VARCHAR(64) PRIMARY KEY,
        `module_name` VARCHAR(64) NOT NULL,
        `action_name` VARCHAR(64) NOT NULL,
        `description` VARCHAR(255) DEFAULT NULL,
        UNIQUE KEY `uq_mod_act` (`module_name`, `action_name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `role_permissions` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `role_id` VARCHAR(64) NOT NULL,
        `permission_id` VARCHAR(64) NOT NULL,
        UNIQUE KEY `uq_role_perm` (`role_id`, `permission_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `staff` (
        `id` VARCHAR(64) PRIMARY KEY,
        `user_id` VARCHAR(64) DEFAULT NULL,
        `username` VARCHAR(80) NOT NULL UNIQUE,
        `password_hash` VARCHAR(255) NOT NULL,
        `full_name` VARCHAR(150) NOT NULL,
        `email` VARCHAR(150) DEFAULT NULL,
        `phone` VARCHAR(32) DEFAULT NULL,
        `staff_code` VARCHAR(40) NOT NULL UNIQUE,
        `department_id` VARCHAR(64) DEFAULT NULL,
        `designation_id` VARCHAR(64) DEFAULT NULL,
        `assigned_state_id` INT DEFAULT NULL,
        `assigned_district_id` INT DEFAULT NULL,
        `assigned_only_flag` TINYINT(1) NOT NULL DEFAULT 0,
        `status` VARCHAR(20) NOT NULL DEFAULT 'active',
        `two_factor_enabled` TINYINT(1) NOT NULL DEFAULT 0,
        `two_factor_method` VARCHAR(20) NOT NULL DEFAULT 'totp',
        `two_factor_secret` VARCHAR(128) DEFAULT NULL,
        `joining_date` DATE DEFAULT NULL,
        `last_login_at` DATETIME DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX `idx_staff_status` (`status`),
        INDEX `idx_staff_dept` (`department_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `staff_roles` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `staff_id` VARCHAR(64) NOT NULL,
        `role_id` VARCHAR(64) NOT NULL,
        UNIQUE KEY `uq_staff_role` (`staff_id`, `role_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `staff_permission_overrides` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `staff_id` VARCHAR(64) NOT NULL,
        `permission_id` VARCHAR(64) NOT NULL,
        `allowed` TINYINT(1) NOT NULL DEFAULT 1,
        `expires_at` DATETIME DEFAULT NULL,
        UNIQUE KEY `uq_staff_perm` (`staff_id`, `permission_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `staff_assignments` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `staff_id` VARCHAR(64) NOT NULL,
        `record_type` VARCHAR(40) NOT NULL,
        `record_id` VARCHAR(64) NOT NULL,
        `assigned_by` VARCHAR(64) DEFAULT NULL,
        `assigned_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `status` VARCHAR(30) NOT NULL DEFAULT 'assigned',
        INDEX `idx_sa_staff` (`staff_id`, `status`),
        INDEX `idx_sa_rec` (`record_type`, `record_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `staff_tasks` (
        `id` VARCHAR(64) PRIMARY KEY,
        `title` VARCHAR(200) NOT NULL,
        `description` TEXT DEFAULT NULL,
        `assigned_to` VARCHAR(64) NOT NULL,
        `priority` VARCHAR(20) NOT NULL DEFAULT 'medium',
        `due_date` DATETIME DEFAULT NULL,
        `status` VARCHAR(30) NOT NULL DEFAULT 'pending',
        `created_by` VARCHAR(64) DEFAULT NULL,
        `completed_at` DATETIME DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_st_assignee` (`assigned_to`, `status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // 6. Security Sessions, Login History, Audit Logs & System Settings
    $pdo->exec("CREATE TABLE IF NOT EXISTS `admin_sessions` (
        `id` VARCHAR(64) PRIMARY KEY,
        `staff_id` VARCHAR(64) NOT NULL,
        `token_hash` CHAR(64) NOT NULL UNIQUE,
        `ip_address` VARCHAR(64) DEFAULT NULL,
        `device_info` VARCHAR(255) DEFAULT NULL,
        `expires_at` DATETIME NOT NULL,
        `revoked_at` DATETIME DEFAULT NULL,
        `last_seen_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_sess_staff` (`staff_id`, `revoked_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `login_history` (
        `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
        `user_id` VARCHAR(64) DEFAULT NULL,
        `username` VARCHAR(100) DEFAULT NULL,
        `ip_address` VARCHAR(64) DEFAULT NULL,
        `device_info` VARCHAR(255) DEFAULT NULL,
        `login_status` VARCHAR(30) NOT NULL,
        `failure_reason` VARCHAR(150) DEFAULT NULL,
        `logged_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_lh_user` (`user_id`, `logged_at`),
        INDEX `idx_lh_ip` (`ip_address`, `login_status`, `logged_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `audit_logs` (
        `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
        `actor_id` VARCHAR(64) DEFAULT NULL,
        `actor_name` VARCHAR(150) DEFAULT NULL,
        `action` VARCHAR(80) NOT NULL,
        `module` VARCHAR(64) NOT NULL,
        `record_type` VARCHAR(64) DEFAULT NULL,
        `record_id` VARCHAR(64) DEFAULT NULL,
        `old_values_json` JSON DEFAULT NULL,
        `new_values_json` JSON DEFAULT NULL,
        `ip_address` VARCHAR(64) DEFAULT NULL,
        `device_info` VARCHAR(255) DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_al_actor` (`actor_id`),
        INDEX `idx_al_mod` (`module`, `action`),
        INDEX `idx_al_created` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `system_settings` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `setting_key` VARCHAR(100) NOT NULL UNIQUE,
        `setting_value` TEXT,
        `updated_by` VARCHAR(64) DEFAULT NULL,
        `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // 7. Revenue, Support, Marketing & Fraud Tables (Phase 2/3 Complete Enterprise Modules)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `packages` (
        `id` VARCHAR(64) PRIMARY KEY,
        `name` VARCHAR(150) NOT NULL,
        `package_type` VARCHAR(40) NOT NULL DEFAULT 'featured',
        `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        `validity_days` INT NOT NULL DEFAULT 30,
        `ad_limit` INT NOT NULL DEFAULT 1,
        `features_json` JSON DEFAULT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `coupons` (
        `id` VARCHAR(64) PRIMARY KEY,
        `code` VARCHAR(50) NOT NULL UNIQUE,
        `discount_type` VARCHAR(20) NOT NULL DEFAULT 'percent',
        `discount_value` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        `max_uses` INT NOT NULL DEFAULT 100,
        `used_count` INT NOT NULL DEFAULT 0,
        `expires_at` DATE DEFAULT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `refunds` (
        `id` VARCHAR(64) PRIMARY KEY,
        `transaction_id` VARCHAR(120) NOT NULL,
        `user_name` VARCHAR(150) DEFAULT NULL,
        `user_phone` VARCHAR(40) DEFAULT NULL,
        `amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        `reason` TEXT DEFAULT NULL,
        `status` VARCHAR(30) NOT NULL DEFAULT 'pending',
        `requested_by` VARCHAR(64) DEFAULT NULL,
        `approved_by` VARCHAR(64) DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `support_tickets` (
        `id` VARCHAR(64) PRIMARY KEY,
        `ticket_number` VARCHAR(32) NOT NULL UNIQUE,
        `ticket_kind` VARCHAR(30) NOT NULL DEFAULT 'support',
        `user_name` VARCHAR(150) DEFAULT NULL,
        `user_phone` VARCHAR(40) DEFAULT NULL,
        `ad_id` VARCHAR(64) DEFAULT NULL,
        `category` VARCHAR(80) NOT NULL DEFAULT 'General Enquiry',
        `subject` VARCHAR(255) NOT NULL,
        `description` TEXT,
        `priority` VARCHAR(20) NOT NULL DEFAULT 'medium',
        `status` VARCHAR(30) NOT NULL DEFAULT 'open',
        `assigned_staff_id` VARCHAR(64) DEFAULT NULL,
        `resolved_at` DATETIME DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_st_status` (`status`, `priority`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `ticket_messages` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `ticket_id` VARCHAR(64) NOT NULL,
        `sender_name` VARCHAR(150) DEFAULT NULL,
        `sender_type` VARCHAR(20) NOT NULL DEFAULT 'staff',
        `is_internal` TINYINT(1) NOT NULL DEFAULT 0,
        `message` TEXT NOT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_tm_ticket` (`ticket_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `faq_items` (
        `id` VARCHAR(64) PRIMARY KEY,
        `category` VARCHAR(80) NOT NULL DEFAULT 'General',
        `question` VARCHAR(255) NOT NULL,
        `answer` TEXT NOT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `display_order` INT NOT NULL DEFAULT 10
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `banners` (
        `id` VARCHAR(64) PRIMARY KEY,
        `title` VARCHAR(200) NOT NULL,
        `image_url` VARCHAR(600) NOT NULL,
        `target_url` VARCHAR(600) DEFAULT NULL,
        `placement` VARCHAR(40) NOT NULL DEFAULT 'homepage_top',
        `device_type` VARCHAR(20) NOT NULL DEFAULT 'all',
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `clicks` INT NOT NULL DEFAULT 0,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `blocked_phones` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `phone` VARCHAR(32) NOT NULL UNIQUE,
        `reason` VARCHAR(255) DEFAULT NULL,
        `blocked_by` VARCHAR(64) DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `blocked_ips` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `ip_address` VARCHAR(64) NOT NULL UNIQUE,
        `reason` VARCHAR(255) DEFAULT NULL,
        `blocked_by` VARCHAR(64) DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `fraud_events` (
        `id` VARCHAR(64) PRIMARY KEY,
        `user_id` VARCHAR(64) DEFAULT NULL,
        `ad_id` VARCHAR(64) DEFAULT NULL,
        `risk_score` INT NOT NULL DEFAULT 0,
        `reason` TEXT,
        `status` VARCHAR(30) NOT NULL DEFAULT 'open',
        `reviewed_by` VARCHAR(64) DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // Seed Permissions, Roles, Staff, India Locations, Categories & Defaults
    seedDefaultRbac($pdo);
    seedDefaultDepartmentsAndDesignations($pdo);
    seedDefaultSuperAdminStaff($pdo);
    seedDefaultModerationSettings($pdo);
    seedIndiaLocations($pdo);
    syncCategoriesFromJsonToDb($pdo);
    backfillMarketplaceUsers($pdo);
    seedEnterprisePhase2Defaults($pdo);

    @file_put_contents($lockFile, gmdate('Y-m-d\TH:i:s\Z'));
    return ['migrated' => true, 'version' => PHASE1_SCHEMA_VERSION, 'notes' => $log];
}

function seedDefaultRbac(PDO $pdo): void {
    $modules = [
        'dashboard', 'users', 'ads', 'categories', 'locations',
        'payments', 'packages', 'staff', 'permissions', 'complaints',
        'support_tickets', 'marketing', 'reports', 'seo',
        'system_settings', 'audit_logs', 'backup_restore'
    ];
    $actions = ['view', 'create', 'edit', 'delete', 'approve', 'reject', 'assign', 'export', 'restore', 'manage_settings'];

    $permStmt = $pdo->prepare("INSERT IGNORE INTO `permissions` (`id`, `module_name`, `action_name`, `description`) VALUES (?, ?, ?, ?)");
    foreach ($modules as $m) {
        foreach ($actions as $a) {
            $permStmt->execute(["{$m}.{$a}", $m, $a, ucfirst($a) . ' on ' . str_replace('_', ' ', $m)]);
        }
    }

    $roles = [
        ['role_super_admin', 'super_admin', 'Super Admin', 'Full unrestricted system control', 1],
        ['role_admin', 'admin', 'Admin', 'High-level operations except Super Admin/System/Backup', 1],
        ['role_ops_mgr', 'operations_manager', 'Operations Manager', 'Regional operations, ads & staff workflows', 1],
        ['role_moderator', 'ad_moderator', 'Ad Moderator', 'Ad review, approve, reject & complaint triage', 1],
        ['role_support', 'customer_support', 'Customer Support', 'User support tickets, complaints & account checks', 1],
        ['role_content', 'content_manager', 'Content Manager', 'Categories, custom fields, SEO & static content', 1],
        ['role_marketing', 'marketing_manager', 'Marketing Manager', 'Banners, push/SMS/WhatsApp campaigns', 1],
        ['role_finance', 'finance_manager', 'Finance Manager', 'Payments, packages, coupons, invoices & refunds', 1],
        ['role_analyst', 'reports_analyst', 'Reports Analyst', 'Analytics dashboards, reports & exports', 1],
    ];
    $rStmt = $pdo->prepare("INSERT IGNORE INTO `roles` (`id`, `role_key`, `role_name`, `description`, `is_system_role`) VALUES (?, ?, ?, ?, ?)");
    foreach ($roles as $r) {
        $rStmt->execute($r);
    }

    // Matrix mapping per Section 8
    $all = $actions;
    $matrix = [
        'role_super_admin' => array_fill_keys($modules, $all),
        'role_admin' => [
            'dashboard' => $all, 'users' => $all, 'ads' => $all, 'categories' => $all,
            'locations' => $all, 'payments' => ['view', 'export'], 'packages' => ['view', 'create', 'edit'],
            'staff' => ['view', 'create', 'edit', 'assign'], 'permissions' => [],
            'complaints' => $all, 'support_tickets' => $all,
            'marketing' => ['view', 'create', 'edit'], 'reports' => ['view', 'export'],
            'seo' => ['view', 'create', 'edit'], 'system_settings' => [],
            'audit_logs' => ['view', 'export'], 'backup_restore' => [],
        ],
        'role_ops_mgr' => [
            'dashboard' => ['view', 'export'], 'users' => ['view', 'edit'],
            'ads' => ['view', 'edit', 'approve', 'reject', 'assign', 'restore'],
            'categories' => ['view', 'edit'], 'locations' => ['view', 'create', 'edit'],
            'complaints' => ['view', 'assign', 'edit'], 'support_tickets' => ['view', 'assign', 'edit'],
            'staff' => ['view', 'assign'], 'reports' => ['view', 'export'], 'audit_logs' => ['view'],
        ],
        'role_moderator' => [
            'dashboard' => ['view'], 'users' => ['view'],
            'ads' => ['view', 'approve', 'reject'], 'categories' => ['view'],
            'locations' => ['view'], 'complaints' => ['view', 'edit'], 'reports' => ['view'],
        ],
        'role_support' => [
            'dashboard' => ['view'], 'users' => ['view', 'edit'], 'ads' => ['view'],
            'payments' => ['view'], 'complaints' => ['view', 'create', 'edit'],
            'support_tickets' => ['view', 'create', 'edit', 'assign'], 'reports' => ['view'],
        ],
        'role_content' => [
            'dashboard' => ['view'], 'categories' => ['view', 'create', 'edit', 'manage_settings'],
            'locations' => ['view', 'create', 'edit'], 'seo' => ['view', 'create', 'edit', 'manage_settings'],
            'ads' => ['view', 'edit'],
        ],
        'role_marketing' => [
            'dashboard' => ['view'], 'marketing' => $all, 'seo' => ['view', 'edit'],
            'reports' => ['view', 'export'], 'ads' => ['view'],
        ],
        'role_finance' => [
            'dashboard' => ['view', 'export'], 'payments' => $all, 'packages' => $all,
            'reports' => ['view', 'export'], 'users' => ['view'], 'ads' => ['view'],
        ],
        'role_analyst' => [
            'dashboard' => ['view', 'export'], 'reports' => ['view', 'create', 'export'],
            'users' => ['view'], 'ads' => ['view'], 'locations' => ['view'],
            'categories' => ['view'], 'payments' => ['view'],
        ],
    ];

    $rpStmt = $pdo->prepare("INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`) VALUES (?, ?)");
    foreach ($matrix as $roleId => $modMap) {
        foreach ($modMap as $mod => $acts) {
            foreach ($acts as $act) {
                $rpStmt->execute([$roleId, "{$mod}.{$act}"]);
            }
        }
    }
}

function seedDefaultDepartmentsAndDesignations(PDO $pdo): void {
    $depts = [
        ['dept_exec', 'Executive & Governance', 'Platform leadership and system administration'],
        ['dept_mod', 'Ad Moderation & Trust', 'Hybrid review, quality control and fraud screening'],
        ['dept_support', 'Customer Support', 'Ticket handling, user verification and complaints'],
        ['dept_content', 'Catalog & SEO', 'Categories, custom fields, India locations and SEO'],
        ['dept_growth', 'Revenue & Marketing', 'Packages, Razorpay reconciliation and campaigns'],
    ];
    $dStmt = $pdo->prepare("INSERT IGNORE INTO `departments` (`id`, `name`, `description`) VALUES (?, ?, ?)");
    foreach ($depts as $d) $dStmt->execute($d);

    $desigs = [
        ['desig_super', 'Chief Platform Administrator', 'Super Admin control'],
        ['desig_mgr', 'Operations Manager', 'Team lead and SLA escalation'],
        ['desig_mod', 'Trust & Safety Moderator', 'Ad approval and rejection specialist'],
        ['desig_sup', 'Support Executive', 'Customer ticketing and KYC checks'],
        ['desig_fin', 'Finance Analyst', 'Payments, GST invoices and refunds'],
    ];
    $dgStmt = $pdo->prepare("INSERT IGNORE INTO `designations` (`id`, `name`, `description`) VALUES (?, ?, ?)");
    foreach ($desigs as $dg) $dgStmt->execute($dg);
}

function seedDefaultSuperAdminStaff(PDO $pdo): void {
    $username = defined('SUPER_ADMIN_USER') ? SUPER_ADMIN_USER : 'admin3';
    $rawPass = defined('SUPER_ADMIN_PASS') ? SUPER_ADMIN_PASS : '000003';
    $hash = password_hash($rawPass, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("SELECT `id` FROM `staff` WHERE `username` = ? LIMIT 1");
    $stmt->execute([$username]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$existing) {
        $ins = $pdo->prepare("INSERT INTO `staff` (`id`, `username`, `password_hash`, `full_name`, `email`, `phone`, `staff_code`, `department_id`, `designation_id`, `status`, `joining_date`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', CURDATE())");
        $ins->execute([
            'staff_super_1',
            $username,
            $hash,
            defined('ADMIN_NAME') ? ADMIN_NAME . ' (Super Admin)' : 'MithraAds Super Admin',
            defined('ADMIN_EMAIL') ? ADMIN_EMAIL : 'info@mithraads.com',
            defined('ADMIN_PHONE') ? ADMIN_PHONE : '+91 99421 01990',
            'MA-0001',
            'dept_exec',
            'desig_super',
        ]);
        $pdo->prepare("INSERT IGNORE INTO `staff_roles` (`staff_id`, `role_id`) VALUES (?, ?)")
            ->execute(['staff_super_1', 'role_super_admin']);
    }
}

function seedDefaultModerationSettings(PDO $pdo): void {
    $defaults = [
        'hybrid_auto_approve_enabled' => '1',
        'auto_approve_max_risk_score' => '25',
        'daily_free_ads_per_user' => '5',
        'default_ad_expiry_days' => '45',
        'prohibited_keywords' => 'scam,betting,casino,lottery,jackpot,fake currency,hacking,weapons,escort,black magic',
        'require_images_for_auto_approve' => '0',
        'flag_duplicate_titles' => '1',
        'timezone_display' => 'Asia/Kolkata'
    ];
    $stmt = $pdo->prepare("INSERT IGNORE INTO `system_settings` (`setting_key`, `setting_value`, `updated_by`) VALUES (?, ?, 'system')");
    foreach ($defaults as $k => $v) {
        $stmt->execute([$k, $v]);
    }
}

function seedIndiaLocations(PDO $pdo): void {
    $pdo->prepare("INSERT IGNORE INTO `countries` (`name`, `iso_code`, `is_active`) VALUES ('India', 'IN', 1)")->execute();
    $cRow = $pdo->query("SELECT `id` FROM `countries` WHERE `iso_code` = 'IN' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if (!$cRow) return;
    $countryId = (int)$cRow['id'];

    $stateStmt = $pdo->prepare("INSERT IGNORE INTO `states` (`country_id`, `name`, `code`, `is_active`) VALUES (?, ?, ?, 1)");
    foreach (getAllIndianStatesAndUTs() as $s) {
        $stateStmt->execute([$countryId, $s['name'], $s['code']]);
    }

    $stateRows = $pdo->query("SELECT `id`, `code` FROM `states` WHERE `country_id` = {$countryId}")->fetchAll(PDO::FETCH_ASSOC);
    $codeToStateId = [];
    foreach ($stateRows as $r) $codeToStateId[$r['code']] = (int)$r['id'];

    $distStmt = $pdo->prepare("INSERT IGNORE INTO `districts` (`state_id`, `name`, `is_active`) VALUES (?, ?, 1)");
    foreach (getDefaultDistrictsByStateCode() as $code => $dists) {
        $sid = $codeToStateId[$code] ?? null;
        if (!$sid) continue;
        foreach ($dists as $dName) {
            $distStmt->execute([$sid, $dName]);
        }
    }

    $cityStmt = $pdo->prepare("INSERT IGNORE INTO `cities` (`district_id`, `name`, `is_active`) VALUES (?, ?, 1)");
    $locStmt = $pdo->prepare("INSERT IGNORE INTO `localities` (`city_id`, `name`, `postal_code`, `is_active`) VALUES (?, ?, ?, 1)");

    $distLookup = [];
    foreach ($pdo->query("SELECT `id`, `name` FROM `districts`")->fetchAll(PDO::FETCH_ASSOC) as $dr) {
        $distLookup[$dr['name']] = (int)$dr['id'];
    }

    foreach (getDefaultCitiesAndLocalities() as $distName => $citiesMap) {
        $did = $distLookup[$distName] ?? null;
        if (!$did) continue;
        foreach ($citiesMap as $cityName => $locs) {
            $cityStmt->execute([$did, $cityName]);
            $cQuery = $pdo->prepare("SELECT `id` FROM `cities` WHERE `district_id` = ? AND `name` = ? LIMIT 1");
            $cQuery->execute([$did, $cityName]);
            $cityRow = $cQuery->fetch(PDO::FETCH_ASSOC);
            if (!$cityRow) continue;
            $cid = (int)$cityRow['id'];
            foreach ($locs as $loc) {
                $locStmt->execute([$cid, $loc['name'], $loc['postal_code'] ?? null]);
            }
        }
    }
}

function syncCategoriesFromJsonToDb(PDO $pdo): void {
    $catCount = (int)$pdo->query("SELECT COUNT(*) FROM `categories`")->fetchColumn();
    if ($catCount > 0) return;

    $catFile = DATA_DIR . '/categories.json';
    $cats = file_exists($catFile) ? json_decode(file_get_contents($catFile), true) : [];
    if (!is_array($cats) || empty($cats)) return;

    $cStmt = $pdo->prepare("INSERT IGNORE INTO `categories` (`id`, `parent_id`, `name`, `name_ta`, `slug`, `badge`, `icon`, `image`, `display_order`, `is_active`) VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, 1)");
    $subStmt = $pdo->prepare("INSERT IGNORE INTO `categories` (`id`, `parent_id`, `name`, `slug`, `icon`, `display_order`, `is_active`) VALUES (?, ?, ?, ?, '•', ?, 1)");

    $order = 1;
    foreach ($cats as $cat) {
        $id = $cat['id'] ?? ('cat_' . $order);
        $nameEn = $cat['nameEn'] ?? $id;
        $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($nameEn)));
        $cStmt->execute([
            $id,
            $nameEn,
            $cat['nameTa'] ?? '',
            trim($slug, '-'),
            $cat['badge'] ?? '',
            $cat['icon'] ?? '📁',
            $cat['image'] ?? '',
            $order * 10
        ]);
        if (!empty($cat['subcategories']) && is_array($cat['subcategories'])) {
            $subOrd = 1;
            foreach ($cat['subcategories'] as $sub) {
                $subSlug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim((string)$sub)));
                $subStmt->execute([
                    $id . '__' . trim($subSlug, '-'),
                    $id,
                    (string)$sub,
                    $id . '-' . trim($subSlug, '-'),
                    $subOrd * 10
                ]);
                $subOrd++;
            }
        }
        $order++;
    }

    // Seed baseline dynamic custom fields for Cars, Mobiles, Properties
    $cfStmt = $pdo->prepare("INSERT IGNORE INTO `category_custom_fields` (`id`, `category_id`, `field_name`, `field_label`, `field_type`, `options_json`, `is_required`, `is_searchable`, `is_filterable`, `display_order`, `is_active`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
    $defaultFields = [
        ['cf_cars_year', 'cars', 'model_year', 'Model Year', 'number', null, 1, 1, 1, 10],
        ['cf_cars_fuel', 'cars', 'fuel_type', 'Fuel Type', 'dropdown', '["Petrol","Diesel","CNG","Electric","Hybrid"]', 1, 1, 1, 20],
        ['cf_cars_km', 'cars', 'km_driven', 'KM Driven', 'number', null, 0, 0, 1, 30],
        ['cf_props_area', 'properties', 'area_sqft', 'Built / Plot Area', 'number', null, 1, 0, 1, 10],
        ['cf_props_facing', 'properties', 'facing', 'Facing Direction', 'dropdown', '["East","North","South","West","North-East","South-East"]', 0, 0, 1, 20],
        ['cf_props_approval', 'properties', 'approval_type', 'Approval Status', 'dropdown', '["DTCP Approved","RERA Approved","Panchayat Approved","Unapproved"]', 0, 1, 1, 30],
        ['cf_mob_storage', 'mobiles', 'storage_gb', 'Storage Capacity', 'dropdown', '["64 GB","128 GB","256 GB","512 GB","1 TB"]', 0, 1, 1, 10],
        ['cf_jobs_shift', 'jobs', 'job_type', 'Job Type', 'dropdown', '["Full Time","Part Time","Work From Home","Contract"]', 1, 1, 1, 10],
    ];
    foreach ($defaultFields as $df) {
        $cfStmt->execute($df);
    }
}

function backfillMarketplaceUsers(PDO $pdo): void {
    // Sync from live_users & properties sellers without breaking existing data
    try {
        $rows = $pdo->query("SELECT `user_id`, `user_name`, `user_phone`, `user_email`, MAX(`last_active`) AS last_seen, MIN(`created_at`) AS first_seen FROM `live_users` GROUP BY `user_id`, `user_name`, `user_phone`, `user_email`")->fetchAll(PDO::FETCH_ASSOC);
        $uStmt = $pdo->prepare("INSERT IGNORE INTO `users` (`id`, `name`, `email`, `phone`, `account_status`, `phone_verified_at`, `last_active_at`, `created_at`) VALUES (?, ?, ?, ?, 'active', ?, ?, ?)");
        foreach ($rows as $r) {
            $uid = trim((string)($r['user_id'] ?? ''));
            if ($uid === '') continue;
            $phone = trim((string)($r['user_phone'] ?? ''));
            $email = trim((string)($r['user_email'] ?? ''));
            $uStmt->execute([
                $uid,
                $r['user_name'] ?: 'Marketplace User',
                $email ?: null,
                $phone ?: null,
                $phone !== '' ? $r['first_seen'] : null,
                $r['last_seen'],
                $r['first_seen'] ?: gmdate('Y-m-d H:i:s'),
            ]);
        }
    } catch (Exception $e) {}

    // Also ensure sellers from properties exist in users table
    try {
        $pRows = $pdo->query("SELECT DISTINCT `sellerName`, `sellerPhone`, `agent_email`, MIN(`postedDate`) AS first_post FROM `properties` WHERE COALESCE(`sellerPhone`, '') != '' GROUP BY `sellerName`, `sellerPhone`, `agent_email`")->fetchAll(PDO::FETCH_ASSOC);
        $uStmt2 = $pdo->prepare("INSERT IGNORE INTO `users` (`id`, `name`, `email`, `phone`, `account_status`, `phone_verified_at`, `created_at`) VALUES (?, ?, ?, ?, 'active', ?, ?)");
        foreach ($pRows as $pr) {
            $cleanPhone = preg_replace('/[^0-9]/', '', (string)$pr['sellerPhone']);
            if (strlen($cleanPhone) < 8) continue;
            $uid = 'user_' . substr($cleanPhone, -10);
            $uStmt2->execute([
                $uid,
                $pr['sellerName'] ?: 'Seller',
                $pr['agent_email'] ?: null,
                $pr['sellerPhone'],
                $pr['first_post'] ?: gmdate('Y-m-d H:i:s'),
                $pr['first_post'] ?: gmdate('Y-m-d H:i:s'),
            ]);
        }
    } catch (Exception $e) {}
}

function seedEnterprisePhase2Defaults(PDO $pdo): void {
    try {
        if ((int)$pdo->query("SELECT COUNT(*) FROM `packages`")->fetchColumn() === 0) {
            $pkgStmt = $pdo->prepare("INSERT IGNORE INTO `packages` (`id`, `name`, `package_type`, `price`, `validity_days`, `ad_limit`, `features_json`, `is_active`) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
            $pkgs = [
                ['pkg_free', 'Free Standard Listing', 'free', 0, 45, 5, '["45 days visibility","Direct chat & call","Standard search rank"]'],
                ['pkg_featured_7', 'Featured Ad Spotlight (7 Days)', 'featured', 199, 7, 1, '["Top featured badge","Homepage carousel priority","3x buyer reach"]'],
                ['pkg_premium_30', 'Premium Seller Pack (30 Days)', 'premium', 499, 30, 5, '["5 boosted listings","Verified seller badge","Priority support"]'],
                ['pkg_dealer_pro', 'Business & Dealer Pro Plan', 'subscription', 1499, 30, 25, '["25 active ads","Featured dealer tag","Dedicated account help"]'],
            ];
            foreach ($pkgs as $p) $pkgStmt->execute($p);
        }

        if ((int)$pdo->query("SELECT COUNT(*) FROM `coupons`")->fetchColumn() === 0) {
            $pdo->prepare("INSERT IGNORE INTO `coupons` (`id`, `code`, `discount_type`, `discount_value`, `max_uses`, `expires_at`, `is_active`) VALUES ('cpn_welcome20', 'MITHRA20', 'percent', 20.00, 500, '2027-12-31', 1)")->execute();
        }

        if ((int)$pdo->query("SELECT COUNT(*) FROM `faq_items`")->fetchColumn() === 0) {
            $fStmt = $pdo->prepare("INSERT IGNORE INTO `faq_items` (`id`, `category`, `question`, `answer`, `display_order`, `is_active`) VALUES (?, ?, ?, ?, ?, 1)");
            $faqs = [
                ['faq_1', 'Posting Ads', 'How do I post an ad on MithraAds?', 'Tap "+ Sell", select your category, upload clear photos, add location and price, and submit.', 10],
                ['faq_2', 'Account & Contact', 'How does direct seller contact work?', 'New users receive free contact views; optional premium paywall contacts can be unlocked via Razorpay.', 20],
                ['faq_3', 'Safety', 'How can I stay safe when buying or selling?', 'Meet in a public place, inspect the item or original documents before paying, and report suspicious listings.', 30],
            ];
            foreach ($faqs as $f) $fStmt->execute($f);
        }
    } catch (Exception $e) {}
}
