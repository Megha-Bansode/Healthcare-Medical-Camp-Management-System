<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/config/database.php';

function hmcm_database(): PDO
{
    global $pdo;

    if (!$pdo instanceof PDO) {
        throw new RuntimeException('The application database connection is unavailable.');
    }

    hmcm_initialize_clinical_database($pdo);

    return $pdo;
}

function hmcm_initialize_clinical_database(PDO $connection): void
{
    static $initialized = false;

    if ($initialized) {
        return;
    }

    $schemaPath = dirname(__DIR__, 3) . '/database/clinical_module.sql';
    $seedPath = dirname(__DIR__, 3) . '/database/clinical_seed.sql';
    $schema = is_file($schemaPath) ? file_get_contents($schemaPath) : false;
    $seed = is_file($seedPath) ? file_get_contents($seedPath) : false;

    if ($schema === false || $seed === false) {
        throw new RuntimeException('The clinical module schema or seed data is unavailable.');
    }

    hmcm_execute_sql_script($connection, $schema);

    $doctorColumns = $connection->query('DESCRIBE `clinical_doctors`')->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('user_id', $doctorColumns, true)) {
        $connection->exec('ALTER TABLE `clinical_doctors` ADD COLUMN `user_id` INT DEFAULT NULL AFTER `id`');
        $connection->exec('ALTER TABLE `clinical_doctors` ADD UNIQUE KEY `uq_clinical_doctor_user` (`user_id`)');
    }

    $connection->beginTransaction();
    try {
        hmcm_execute_sql_script($connection, $seed);
        $connection->commit();
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $error;
    }

    $initialized = true;
}

function hmcm_execute_sql_script(PDO $connection, string $script): void
{
    $statements = preg_split('/;\s*(?:\r?\n|$)/', $script) ?: [];

    foreach ($statements as $statement) {
        $statement = trim($statement);
        if ($statement !== '') {
            $connection->exec($statement);
        }
    }
}
