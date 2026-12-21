-- Database Schema for PANGMUT (Pangsit Imut) Digital Business Expo
-- Program Studi Sistem Informasi - Universitas Malikussaleh

CREATE DATABASE IF NOT EXISTS `pangmut_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `pangmut_db`;

CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(32) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `price` INT UNSIGNED NOT NULL DEFAULT 10000,
  `stock` INT NOT NULL DEFAULT 50,
  `badge` VARCHAR(50) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `queue_code` VARCHAR(16) NOT NULL UNIQUE,
  `customer_name` VARCHAR(100) NOT NULL,
  `customer_phone` VARCHAR(30) DEFAULT NULL,
  `payment_method` ENUM('qris', 'cash') NOT NULL DEFAULT 'qris',
  `payment_status` ENUM('unpaid', 'paid') NOT NULL DEFAULT 'unpaid',
  `order_status` ENUM('pending', 'cooking', 'ready', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  `total_amount` INT UNSIGNED NOT NULL,
  `notes` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT UNSIGNED NOT NULL,
  `menu_item_id` INT UNSIGNED NOT NULL,
  `item_name` VARCHAR(100) NOT NULL,
  `spice_level` VARCHAR(50) NOT NULL DEFAULT 'Original',
  `qty` INT UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` INT UNSIGNED NOT NULL DEFAULT 10000,
  `subtotal` INT UNSIGNED NOT NULL,
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_menu` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `feedbacks` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `queue_code` VARCHAR(16) DEFAULT NULL,
  `customer_name` VARCHAR(100) NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `comment` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `menu_items` (`code`, `name`, `description`, `price`, `stock`, `badge`, `is_active`)
VALUES
  ('pangmut-rebus', 'Pangmut Rebus', 'Pangsit imut rebus lembut isi ayam gurih (tanpa kuah), disajikan dengan chili oil dalam kemasan terpisah.', 10000, 60, 'Rebus Lembut', 1),
  ('pangmut-goreng', 'Pangmut Goreng', 'Pangsit imut goreng renyah keemasan di luar, juicy di dalam, disajikan dengan chili oil dalam kemasan terpisah.', 10000, 60, 'Best Seller', 1)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `description` = VALUES(`description`),
  `price` = VALUES(`price`);
