-- Programmatic SEO Schema for Auto Parts
-- Database: seo_rankboost

CREATE TABLE IF NOT EXISTS `brands` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `models` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `brand_id` INT NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`brand_id`) REFERENCES `brands`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `brand_model_slug` (`brand_id`, `slug`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `parts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `locations_states` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `code` CHAR(2) NOT NULL UNIQUE,
    `slug` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `locations_cities` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `state_id` INT NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL,
    FOREIGN KEY (`state_id`) REFERENCES `locations_states`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `state_city_slug` (`state_id`, `slug`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `dealers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_name` VARCHAR(255) NOT NULL,
    `balance` DECIMAL(10,2) DEFAULT 0.00,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `listings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `brand_id` INT NOT NULL,
    `model_id` INT NOT NULL,
    `part_id` INT NOT NULL,
    `city_id` INT NOT NULL,
    `dealer_id` INT,
    `price` DECIMAL(10,2),
    `year` SMALLINT,
    `mileage` INT DEFAULT 0,
    `condition` ENUM('new', 'used', 'rebuilt') DEFAULT 'used',
    `seller_name` VARCHAR(255),
    `seller_phone` VARCHAR(20),
    `description` TEXT,
    `impressions` INT DEFAULT 0,
    `status` ENUM('active', 'sold', 'expired') DEFAULT 'active',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`brand_id`) REFERENCES `brands`(`id`),
    FOREIGN KEY (`model_id`) REFERENCES `models`(`id`),
    FOREIGN KEY (`part_id`) REFERENCES `parts`(`id`),
    FOREIGN KEY (`city_id`) REFERENCES `locations_cities`(`id`),
    FOREIGN KEY (`dealer_id`) REFERENCES `dealers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `leads` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `listing_id` INT NOT NULL,
    `dealer_id` INT NOT NULL,
    `user_ip` VARCHAR(45),
    `fingerprint` VARCHAR(64),
    `user_agent` TEXT,
    `referrer` VARCHAR(500),
    `is_unique` TINYINT(1) DEFAULT 0,
    `duplicate_reason` VARCHAR(255),
    `status` VARCHAR(50) DEFAULT 'new',
    `date_day` DATE DEFAULT (CURRENT_DATE),
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`listing_id`) REFERENCES `listings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`dealer_id`) REFERENCES `dealers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `api_subscriptions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `api_key` VARCHAR(64) NOT NULL UNIQUE,
    `client_name` VARCHAR(255),
    `request_limit` INT DEFAULT 1000,
    `usage_count` INT DEFAULT 0,
    `status` ENUM('active', 'revoked') DEFAULT 'active',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
