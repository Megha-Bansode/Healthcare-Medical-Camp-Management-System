<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/modules/clinical/backend/database.php';

function initialize_health_worker_schema(PDO $connection): void
{
    static $initialized = false;
    if ($initialized) return;
    hmcm_initialize_clinical_database($connection);

    $columns = $connection->query('DESCRIBE clinical_patients')->fetchAll(PDO::FETCH_COLUMN);
    $compatibility = [
        'verification_status' => "VARCHAR(20) NOT NULL DEFAULT 'Pending'",
        'verified_at' => 'DATETIME DEFAULT NULL',
        'verified_by' => 'INT DEFAULT NULL',
        'attendance_status' => "VARCHAR(20) NOT NULL DEFAULT 'Not Marked'",
        'attendance_date' => 'DATE DEFAULT NULL',
        'attendance_by' => 'INT DEFAULT NULL',
        'updated_by' => 'INT DEFAULT NULL',
    ];
    foreach ($compatibility as $column => $definition) {
        if (!in_array($column, $columns, true)) {
            $connection->exec("ALTER TABLE clinical_patients ADD COLUMN `{$column}` {$definition}");
        }
    }

    $connection->exec(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `camp_assistance_tasks` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `camp_id` VARCHAR(20) DEFAULT NULL,
            `worker_id` INT NOT NULL,
            `task_type` VARCHAR(80) NOT NULL,
            `description` TEXT DEFAULT NULL,
            `priority` VARCHAR(20) NOT NULL DEFAULT 'Normal',
            `status` VARCHAR(20) NOT NULL DEFAULT 'Pending',
            `activity_date` DATE NOT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            KEY `idx_assistance_worker` (`worker_id`),
            KEY `idx_assistance_camp` (`camp_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    SQL);
    $initialized = true;
}

function health_worker_patient_id(PDO $connection): string
{
    do {
        $id = 'PT-' . random_int(10000, 99999);
        $statement = $connection->prepare('SELECT 1 FROM clinical_patients WHERE id=:id');
        $statement->execute(['id'=>$id]);
    } while ($statement->fetchColumn());
    return $id;
}
