<?php
declare(strict_types=1);

/**
 * Konfigurasi & Auto-Setup Database MySQL untuk PANGMUT (Laragon)
 */

const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'pangmut_db';
const DB_USER = 'root';
const DB_PASS = '';

function get_pdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        ensure_schema_initialized($pdo);
        return $pdo;
    } catch (PDOException $e) {
        // Jika database belum ada (SQLSTATE 1049), buat otomatis lalu inisialisasi tabel
        if (str_contains($e->getMessage(), 'Unknown database') || (int) $e->getCode() === 1049) {
            $rootDsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', DB_HOST, DB_PORT);
            $rootPdo = new PDO($rootDsn, DB_USER, DB_PASS, $options);
            $rootPdo->exec(
                'CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
            );
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            ensure_schema_initialized($pdo);
            return $pdo;
        }
        throw $e;
    }
}

function ensure_schema_initialized(PDO $pdo): void
{
    $tableExists = $pdo->query("SHOW TABLES LIKE 'menu_items'")->fetchColumn();
    if ($tableExists) {
        // Sinkronkan deskripsi menu jika masih versi lama (kuah hangat)
        $pdo->exec("
            UPDATE `menu_items`
            SET `badge` = 'Rebus Lembut',
                `description` = 'Pangsit imut rebus lembut isi ayam gurih (tanpa kuah), disajikan dengan chili oil dalam kemasan terpisah.'
            WHERE `code` = 'pangmut-rebus' AND `badge` = 'Kuah Hangat'
        ");
        $pdo->exec("
            UPDATE `menu_items`
            SET `description` = 'Pangsit imut goreng renyah keemasan di luar, juicy di dalam, disajikan dengan chili oil dalam kemasan terpisah.'
            WHERE `code` = 'pangmut-goreng' AND `description` LIKE '%saus sambal%'
        ");
        return;
    }

    $pdo->exec("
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
        ) ENGINE=InnoDB
    ");

    $pdo->exec("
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
        ) ENGINE=InnoDB
    ");

    $pdo->exec("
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
        ) ENGINE=InnoDB
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `feedbacks` (
          `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
          `queue_code` VARCHAR(16) DEFAULT NULL,
          `customer_name` VARCHAR(100) NOT NULL,
          `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
          `comment` VARCHAR(255) DEFAULT NULL,
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");

    $stmt = $pdo->prepare("
        INSERT INTO `menu_items` (`code`, `name`, `description`, `price`, `stock`, `badge`, `is_active`)
        VALUES (?, ?, ?, ?, ?, ?, 1)
    ");

    $stmt->execute([
        'pangmut-rebus',
        'Pangmut Rebus',
        'Pangsit imut rebus lembut isi ayam gurih (tanpa kuah), disajikan dengan chili oil dalam kemasan terpisah.',
        10000,
        60,
        'Rebus Lembut'
    ]);

    $stmt->execute([
        'pangmut-goreng',
        'Pangmut Goreng',
        'Pangsit imut goreng renyah keemasan di luar, juicy di dalam, disajikan dengan chili oil dalam kemasan terpisah.',
        10000,
        60,
        'Best Seller'
    ]);
}
