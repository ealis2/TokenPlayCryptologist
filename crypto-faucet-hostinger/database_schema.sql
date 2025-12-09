-- =============================================
-- CRYPTO FAUCET DATABASE SCHEMA
-- MySQL 5.7+ / MariaDB 10.x
-- =============================================

SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------
-- RANKS (niveaux utilisateurs)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `ranks` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL,
    `xp_required` INT UNSIGNED NOT NULL DEFAULT 0,
    `reward_bonus_percent` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `timer_reduction_percent` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `referral_bonus_percent` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `badge_icon` VARCHAR(100) DEFAULT NULL,
    `color_hex` VARCHAR(7) DEFAULT '#888888',
    `sort_order` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    UNIQUE KEY `idx_name` (`name`),
    KEY `idx_xp` (`xp_required`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Données initiales rangs
INSERT INTO `ranks` (`name`, `xp_required`, `reward_bonus_percent`, `timer_reduction_percent`, `referral_bonus_percent`, `badge_icon`, `color_hex`, `sort_order`) VALUES
('Bronze', 0, 0.00, 0.00, 0.00, 'bronze.svg', '#CD7F32', 1),
('Silver', 1000, 5.00, 5.00, 2.00, 'silver.svg', '#C0C0C0', 2),
('Gold', 5000, 10.00, 10.00, 5.00, 'gold.svg', '#FFD700', 3),
('Platinum', 20000, 15.00, 15.00, 8.00, 'platinum.svg', '#E5E4E2', 4),
('Diamond', 50000, 25.00, 20.00, 12.00, 'diamond.svg', '#B9F2FF', 5);

-- ---------------------------------------------
-- USERS (utilisateurs)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(255) NOT NULL,
    `username` VARCHAR(50) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `email_verified` TINYINT(1) NOT NULL DEFAULT 0,
    `verification_token` VARCHAR(64) DEFAULT NULL,
    `verification_expires` DATETIME DEFAULT NULL,
    `password_reset_token` VARCHAR(64) DEFAULT NULL,
    `password_reset_expires` DATETIME DEFAULT NULL,
    `two_factor_secret` VARCHAR(32) DEFAULT NULL,
    `two_factor_enabled` TINYINT(1) NOT NULL DEFAULT 0,
    `rank_id` INT UNSIGNED NOT NULL DEFAULT 1,
    `xp_total` INT UNSIGNED NOT NULL DEFAULT 0,
    `referrer_id` INT UNSIGNED DEFAULT NULL,
    `referral_code` VARCHAR(16) NOT NULL,
    `referral_earnings` DECIMAL(20,8) NOT NULL DEFAULT 0.00000000,
    `is_admin` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('active', 'suspended', 'banned') NOT NULL DEFAULT 'active',
    `ban_reason` VARCHAR(255) DEFAULT NULL,
    `last_login_at` DATETIME DEFAULT NULL,
    `last_login_ip` VARCHAR(45) DEFAULT NULL,
    `last_claim_ip` VARCHAR(45) DEFAULT NULL,
    `device_fingerprint` VARCHAR(64) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `idx_email` (`email`),
    UNIQUE KEY `idx_username` (`username`),
    UNIQUE KEY `idx_referral_code` (`referral_code`),
    KEY `idx_referrer` (`referrer_id`),
    KEY `idx_rank` (`rank_id`),
    KEY `idx_status` (`status`),
    KEY `idx_last_login_ip` (`last_login_ip`),
    KEY `idx_fingerprint` (`device_fingerprint`),
    CONSTRAINT `fk_users_rank` FOREIGN KEY (`rank_id`) REFERENCES `ranks`(`id`),
    CONSTRAINT `fk_users_referrer` FOREIGN KEY (`referrer_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- CRYPTOCURRENCIES (cryptos supportées)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `cryptocurrencies` (
    `symbol` VARCHAR(10) PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL,
    `icon` VARCHAR(100) DEFAULT NULL,
    `decimals` TINYINT UNSIGNED NOT NULL DEFAULT 8,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `min_withdrawal` DECIMAL(20,8) NOT NULL,
    `withdrawal_fee` DECIMAL(20,8) NOT NULL DEFAULT 0.00000000,
    `reward_min` DECIMAL(20,8) NOT NULL,
    `reward_max` DECIMAL(20,8) NOT NULL,
    `sort_order` TINYINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cryptocurrencies` VALUES
('BTC', 'Bitcoin', 'btc.svg', 8, 1, 0.00010000, 0.00001000, 0.00000010, 0.00000050, 1),
('ETH', 'Ethereum', 'eth.svg', 8, 1, 0.00100000, 0.00010000, 0.00000100, 0.00000500, 2),
('DOGE', 'Dogecoin', 'doge.svg', 8, 1, 5.00000000, 1.00000000, 0.01000000, 0.10000000, 3),
('LTC', 'Litecoin', 'ltc.svg', 8, 1, 0.01000000, 0.00100000, 0.00001000, 0.00010000, 4);

-- ---------------------------------------------
-- WALLETS (portefeuilles utilisateurs)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `wallets` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `crypto_symbol` VARCHAR(10) NOT NULL,
    `balance` DECIMAL(20,8) NOT NULL DEFAULT 0.00000000,
    `pending_withdrawal` DECIMAL(20,8) NOT NULL DEFAULT 0.00000000,
    `withdrawal_address` VARCHAR(128) DEFAULT NULL,
    `total_earned` DECIMAL(20,8) NOT NULL DEFAULT 0.00000000,
    `total_withdrawn` DECIMAL(20,8) NOT NULL DEFAULT 0.00000000,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `idx_user_crypto` (`user_id`, `crypto_symbol`),
    KEY `idx_crypto` (`crypto_symbol`),
    CONSTRAINT `fk_wallets_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_wallets_crypto` FOREIGN KEY (`crypto_symbol`) REFERENCES `cryptocurrencies`(`symbol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- CLAIMS (historique des claims)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `claims` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `crypto_symbol` VARCHAR(10) NOT NULL,
    `base_amount` DECIMAL(20,8) NOT NULL,
    `bonus_amount` DECIMAL(20,8) NOT NULL DEFAULT 0.00000000,
    `final_amount` DECIMAL(20,8) NOT NULL,
    `multiplier` DECIMAL(5,2) NOT NULL DEFAULT 1.00,
    `rank_bonus` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `streak_bonus` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `xp_earned` INT UNSIGNED NOT NULL DEFAULT 0,
    `ip_address` VARCHAR(45) NOT NULL,
    `user_agent` VARCHAR(500) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_user` (`user_id`),
    KEY `idx_crypto` (`crypto_symbol`),
    KEY `idx_created` (`created_at`),
    KEY `idx_ip_date` (`ip_address`, `created_at`),
    CONSTRAINT `fk_claims_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_claims_crypto` FOREIGN KEY (`crypto_symbol`) REFERENCES `cryptocurrencies`(`symbol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- DAILY STREAKS (séries de connexion)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `daily_streaks` (
    `user_id` INT UNSIGNED PRIMARY KEY,
    `current_streak` INT UNSIGNED NOT NULL DEFAULT 0,
    `longest_streak` INT UNSIGNED NOT NULL DEFAULT 0,
    `last_claim_date` DATE DEFAULT NULL,
    `streak_bonus_claimed` TINYINT(1) NOT NULL DEFAULT 0,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_streaks_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- TASKS (tâches rémunérées)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `tasks` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `type` ENUM('video', 'ptc', 'survey', 'game', 'offer') NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `url` VARCHAR(500) DEFAULT NULL,
    `crypto_symbol` VARCHAR(10) NOT NULL,
    `reward_amount` DECIMAL(20,8) NOT NULL,
    `xp_reward` INT UNSIGNED NOT NULL DEFAULT 0,
    `duration_seconds` INT UNSIGNED NOT NULL DEFAULT 0,
    `daily_limit_per_user` INT UNSIGNED NOT NULL DEFAULT 10,
    `total_completions` INT UNSIGNED NOT NULL DEFAULT 0,
    `max_completions` INT UNSIGNED DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `priority` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `start_date` DATETIME DEFAULT NULL,
    `end_date` DATETIME DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_type` (`type`),
    KEY `idx_active` (`is_active`),
    KEY `idx_dates` (`start_date`, `end_date`),
    CONSTRAINT `fk_tasks_crypto` FOREIGN KEY (`crypto_symbol`) REFERENCES `cryptocurrencies`(`symbol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- TASK_COMPLETIONS (tâches complétées)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `task_completions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `task_id` INT UNSIGNED NOT NULL,
    `reward_earned` DECIMAL(20,8) NOT NULL,
    `xp_earned` INT UNSIGNED NOT NULL DEFAULT 0,
    `ip_address` VARCHAR(45) NOT NULL,
    `completed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_user` (`user_id`),
    KEY `idx_task` (`task_id`),
    KEY `idx_user_task_date` (`user_id`, `task_id`, `completed_at`),
    CONSTRAINT `fk_tc_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_tc_task` FOREIGN KEY (`task_id`) REFERENCES `tasks`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- WITHDRAWALS (retraits)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `withdrawals` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `crypto_symbol` VARCHAR(10) NOT NULL,
    `amount` DECIMAL(20,8) NOT NULL,
    `fee` DECIMAL(20,8) NOT NULL DEFAULT 0.00000000,
    `net_amount` DECIMAL(20,8) NOT NULL,
    `address` VARCHAR(128) NOT NULL,
    `tx_hash` VARCHAR(128) DEFAULT NULL,
    `status` ENUM('pending', 'processing', 'completed', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
    `rejection_reason` VARCHAR(255) DEFAULT NULL,
    `processed_by` INT UNSIGNED DEFAULT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `processed_at` DATETIME DEFAULT NULL,
    KEY `idx_user` (`user_id`),
    KEY `idx_status` (`status`),
    KEY `idx_crypto` (`crypto_symbol`),
    KEY `idx_created` (`created_at`),
    CONSTRAINT `fk_withdrawals_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_withdrawals_crypto` FOREIGN KEY (`crypto_symbol`) REFERENCES `cryptocurrencies`(`symbol`),
    CONSTRAINT `fk_withdrawals_admin` FOREIGN KEY (`processed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- REFERRAL_EARNINGS (gains parrainage)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `referral_earnings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `referrer_id` INT UNSIGNED NOT NULL,
    `referral_id` INT UNSIGNED NOT NULL,
    `source_type` ENUM('claim', 'task') NOT NULL,
    `source_id` INT UNSIGNED NOT NULL,
    `crypto_symbol` VARCHAR(10) NOT NULL,
    `original_amount` DECIMAL(20,8) NOT NULL,
    `commission_percent` DECIMAL(5,2) NOT NULL,
    `commission_amount` DECIMAL(20,8) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_referrer` (`referrer_id`),
    KEY `idx_referral` (`referral_id`),
    KEY `idx_created` (`created_at`),
    CONSTRAINT `fk_re_referrer` FOREIGN KEY (`referrer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_re_referral` FOREIGN KEY (`referral_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_re_crypto` FOREIGN KEY (`crypto_symbol`) REFERENCES `cryptocurrencies`(`symbol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- SETTINGS (configuration globale)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
    `key` VARCHAR(100) PRIMARY KEY,
    `value` TEXT NOT NULL,
    `type` ENUM('string', 'int', 'float', 'bool', 'json') NOT NULL DEFAULT 'string',
    `description` VARCHAR(255) DEFAULT NULL,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`key`, `value`, `type`, `description`) VALUES
('site_name', 'CryptoFaucet', 'string', 'Nom du site'),
('claim_cooldown_seconds', '3600', 'int', 'Temps entre deux claims (secondes)'),
('max_claims_per_day', '24', 'int', 'Max claims par jour par compte'),
('max_claims_per_ip_day', '50', 'int', 'Max claims par jour par IP'),
('referral_commission_percent', '15', 'float', 'Commission parrainage (%)'),
('xp_per_claim', '10', 'int', 'XP gagné par claim'),
('streak_bonus_max_percent', '10', 'float', 'Bonus streak max (%)'),
('streak_bonus_per_day', '1', 'float', 'Bonus par jour de streak (%)'),
('maintenance_mode', '0', 'bool', 'Mode maintenance');

-- ---------------------------------------------
-- ACTIVITY_LOGS (logs d'activité)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `action` VARCHAR(50) NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `user_agent` VARCHAR(500) DEFAULT NULL,
    `details` JSON DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_user` (`user_id`),
    KEY `idx_action` (`action`),
    KEY `idx_ip` (`ip_address`),
    KEY `idx_created` (`created_at`),
    CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- SUSPICIOUS_FLAGS (comptes suspects)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `suspicious_flags` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `flag_type` VARCHAR(50) NOT NULL,
    `details` JSON DEFAULT NULL,
    `resolved` TINYINT(1) NOT NULL DEFAULT 0,
    `resolved_by` INT UNSIGNED DEFAULT NULL,
    `resolution_notes` TEXT,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `resolved_at` DATETIME DEFAULT NULL,
    KEY `idx_user` (`user_id`),
    KEY `idx_type` (`flag_type`),
    KEY `idx_resolved` (`resolved`),
    CONSTRAINT `fk_flags_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------
-- MULTIPLIERS (bonus temporaires)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `multipliers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED DEFAULT NULL,
    `type` ENUM('global', 'user') NOT NULL DEFAULT 'user',
    `multiplier` DECIMAL(3,2) NOT NULL DEFAULT 1.00,
    `reason` VARCHAR(100) DEFAULT NULL,
    `starts_at` DATETIME NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_user` (`user_id`),
    KEY `idx_active_dates` (`is_active`, `starts_at`, `expires_at`),
    CONSTRAINT `fk_multipliers_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
