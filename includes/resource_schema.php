<?php
declare(strict_types=1);

function initialize_camp_resource_schema(PDO $connection): void
{
    static $initialized = false;
    if ($initialized) {
        return;
    }

    $connection->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `camp_worker_assignments` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `camp_id` INT NOT NULL,
            `user_id` INT NOT NULL,
            `duty_role` VARCHAR(100) NOT NULL DEFAULT 'Camp Support',
            `shift_start` TIME DEFAULT NULL,
            `shift_end` TIME DEFAULT NULL,
            `notes` TEXT DEFAULT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY `uq_camp_worker` (`camp_id`, `user_id`),
            KEY `idx_worker_user` (`user_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL);

    $connection->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `medicines` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `medicine_name` VARCHAR(150) NOT NULL,
            `category` VARCHAR(100) NOT NULL,
            `stock_quantity` INT NOT NULL DEFAULT 0,
            `supplier` VARCHAR(100) DEFAULT NULL,
            `expiry_date` DATE DEFAULT NULL,
            `status` VARCHAR(30) NOT NULL DEFAULT 'In Stock',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL);

    $connection->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `camp_notifications` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `camp_id` INT DEFAULT NULL,
            `title` VARCHAR(160) NOT NULL,
            `message` TEXT NOT NULL,
            `audience` VARCHAR(50) NOT NULL DEFAULT 'All users',
            `status` VARCHAR(20) NOT NULL DEFAULT 'Draft',
            `publish_at` DATETIME DEFAULT NULL,
            `created_by` INT DEFAULT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            KEY `idx_notification_status` (`status`),
            KEY `idx_notification_camp` (`camp_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL);

    $initialized = true;
}
