<?php
declare(strict_types=1);

function initialize_platform_schema(PDO $connection): void
{
    static $initialized = false;
    if ($initialized) {
        return;
    }

    $connection->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `centers` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `center_code` VARCHAR(20) NOT NULL UNIQUE,
            `name` VARCHAR(150) NOT NULL,
            `email` VARCHAR(100) DEFAULT NULL,
            `state` VARCHAR(50) NOT NULL,
            `district` VARCHAR(100) DEFAULT NULL,
            `contact_person` VARCHAR(100) DEFAULT NULL,
            `contact_number` VARCHAR(20) DEFAULT NULL,
            `status` VARCHAR(20) DEFAULT 'Active',
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL);

    $connection->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `activity_logs` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `action_type` VARCHAR(50) NOT NULL,
            `title` VARCHAR(150) NOT NULL,
            `description` TEXT DEFAULT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL);

    $connection->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `settings` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `setting_key` VARCHAR(50) NOT NULL UNIQUE,
            `setting_value` TEXT DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL);

    $campColumns = $connection->query('DESCRIBE `camps`')->fetchAll(PDO::FETCH_COLUMN);
    $compatibilityColumns = [
        'camp_name' => 'VARCHAR(150) DEFAULT NULL',
        'title' => 'VARCHAR(150) DEFAULT NULL',
        'center_id' => 'INT DEFAULT NULL',
        'patients_treated' => 'INT NOT NULL DEFAULT 0',
        'location' => 'VARCHAR(255) DEFAULT NULL',
        'target_services' => "VARCHAR(255) NOT NULL DEFAULT 'General Healthcare'",
        'start_time' => 'TIME DEFAULT NULL',
        'end_time' => 'TIME DEFAULT NULL',
        'registered_patients' => 'INT NOT NULL DEFAULT 0',
        'assigned_doctors' => 'INT NOT NULL DEFAULT 0',
        'description' => 'TEXT DEFAULT NULL',
    ];

    foreach ($compatibilityColumns as $column => $definition) {
        if (!in_array($column, $campColumns, true)) {
            $connection->exec("ALTER TABLE `camps` ADD COLUMN `{$column}` {$definition}");
        }
    }

    $statusColumn = $connection->query("SHOW COLUMNS FROM `camps` LIKE 'status'")->fetch();
    if ($statusColumn && !str_starts_with(strtolower((string) $statusColumn['Type']), 'varchar(30)')) {
        $connection->exec("ALTER TABLE `camps` MODIFY COLUMN `status` VARCHAR(30) NOT NULL DEFAULT 'Scheduled'");
    }
    $connection->exec("UPDATE `camps` SET `status` = 'Scheduled' WHERE `status` = 'Planned'");
    $connection->exec("UPDATE `camps` SET `status` = 'Ongoing' WHERE `status` = 'Active'");
    $connection->exec("UPDATE `camps` SET `title` = `camp_name` WHERE (`title` IS NULL OR `title` = '')");
    $connection->exec("UPDATE `camps` SET `camp_name` = `title` WHERE (`camp_name` IS NULL OR `camp_name` = '')");

    $centerCount = (int) $connection->query('SELECT COUNT(*) FROM centers')->fetchColumn();
    if ($centerCount === 0) {
        $connection->exec(<<<'SQL'
            INSERT INTO `centers`
                (`center_code`, `name`, `email`, `state`, `district`, `contact_person`, `contact_number`, `status`)
            VALUES
                ('HC-1001', 'City General Hospital', 'hospital@citygen.example', 'Maharashtra', 'Mumbai', 'Dr. Alan Smith', '+91 22 4000 1001', 'Active'),
                ('HC-1002', 'Northside Community Clinic', 'contact@northside.example', 'Karnataka', 'Bengaluru', 'Sarah Jenkins', '+91 80 4000 1002', 'Active'),
                ('HC-1003', 'Westend Rural Health Post', 'westend@ruralhealth.example', 'Delhi', 'New Delhi', 'Mark Ruffalo', '+91 11 4000 1003', 'Inactive')
        SQL);
    }

    $activityCount = (int) $connection->query('SELECT COUNT(*) FROM activity_logs')->fetchColumn();
    if ($activityCount === 0) {
        $connection->exec(<<<'SQL'
            INSERT INTO `activity_logs` (`action_type`, `title`, `description`) VALUES
                ('camp_finished', 'Camp Finished: Northside Eye Clinic', 'Successfully treated 142 patients.'),
                ('center_registered', 'New Center Registered', 'City General Hospital was added to the network.'),
                ('backup', 'Automated Backup Completed', 'System database backed up successfully.')
        SQL);
    }

    $initialized = true;
}
