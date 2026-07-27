<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/modules/clinical/backend/database.php';

function hmcm_is_doctor_role(string $role): bool
{
    $normalized = strtolower(str_replace(['_', ' '], '-', trim($role)));
    return $normalized === 'doctor' || str_ends_with($normalized, '-doctor');
}

function hmcm_sync_clinical_doctor_profile(
    PDO $connection,
    int $userId,
    string $fullName,
    string $role,
    ?string $phone = null
): ?string {
    hmcm_initialize_clinical_database($connection);

    if (!hmcm_is_doctor_role($role)) {
        $connection->prepare('UPDATE clinical_doctors SET user_id = NULL WHERE user_id = :user_id')
            ->execute(['user_id' => $userId]);
        return null;
    }

    $displayName = trim($fullName);
    if ($displayName === '') {
        $displayName = 'Doctor ' . $userId;
    }
    if (!preg_match('/^dr\\.?\\s/i', $displayName)) {
        $displayName = 'Dr. ' . $displayName;
    }

    $statement = $connection->prepare('SELECT id FROM clinical_doctors WHERE user_id = :user_id LIMIT 1');
    $statement->execute(['user_id' => $userId]);
    $profileId = $statement->fetchColumn();

    if (!$profileId) {
        $statement = $connection->prepare(
            'SELECT id FROM clinical_doctors
             WHERE user_id IS NULL
               AND (LOWER(name) = LOWER(:name) OR LOWER(name) = LOWER(:plain_name))
             LIMIT 1'
        );
        $statement->execute([
            'name' => $displayName,
            'plain_name' => preg_replace('/^dr\\.?\\s*/i', '', $displayName),
        ]);
        $profileId = $statement->fetchColumn();
    }

    if ($profileId) {
        $connection->prepare(
            'UPDATE clinical_doctors
             SET user_id = :user_id, name = :name, mobile = COALESCE(NULLIF(:mobile, ""), mobile), active = 1
             WHERE id = :id'
        )->execute([
            'user_id' => $userId,
            'name' => $displayName,
            'mobile' => trim((string) $phone),
            'id' => $profileId,
        ]);
        return (string) $profileId;
    }

    $profileId = 'DR-U' . $userId;
    $connection->prepare(
        'INSERT INTO clinical_doctors
            (id, user_id, name, speciality, registration_number, mobile, active)
         VALUES
            (:id, :user_id, :name, :speciality, :registration_number, NULLIF(:mobile, ""), 1)'
    )->execute([
        'id' => $profileId,
        'user_id' => $userId,
        'name' => $displayName,
        'speciality' => 'General Medicine',
        'registration_number' => 'HMCMS-U-' . $userId,
        'mobile' => trim((string) $phone),
    ]);

    return $profileId;
}

function hmcm_sync_all_doctor_profiles(PDO $connection): void
{
    $users = $connection->query('SELECT id, full_name, role, phone FROM users ORDER BY full_name')->fetchAll();

    foreach ($users as $user) {
        if (!hmcm_is_doctor_role((string) $user['role'])) {
            continue;
        }
        hmcm_sync_clinical_doctor_profile(
            $connection,
            (int) $user['id'],
            (string) $user['full_name'],
            (string) $user['role'],
            isset($user['phone']) ? (string) $user['phone'] : null
        );
    }
}

function hmcm_doctor_account_profiles(PDO $connection): array
{
    $users = $connection->query('SELECT id, full_name, role, phone FROM users ORDER BY full_name')->fetchAll();
    $profiles = [];

    foreach ($users as $user) {
        if (!hmcm_is_doctor_role((string) $user['role'])) {
            continue;
        }

        $profileId = hmcm_sync_clinical_doctor_profile(
            $connection,
            (int) $user['id'],
            (string) $user['full_name'],
            (string) $user['role'],
            isset($user['phone']) ? (string) $user['phone'] : null
        );
        if (!$profileId) {
            continue;
        }

        $statement = $connection->prepare(
            'SELECT id, name, speciality FROM clinical_doctors WHERE id = :id AND active = 1'
        );
        $statement->execute(['id' => $profileId]);
        $profile = $statement->fetch();
        if ($profile) {
            $profiles[] = $profile;
        }
    }

    return $profiles;
}
