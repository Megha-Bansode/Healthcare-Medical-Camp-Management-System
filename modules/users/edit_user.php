<?php
declare(strict_types=1);

require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/clinical_profile_sync.php';
check_auth(['super-admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: user_list.php');
    exit();
}

if (!isset($_POST['csrf_token'], $_SESSION['csrf_token'])
    || !hash_equals((string) $_SESSION['csrf_token'], (string) $_POST['csrf_token'])) {
    header('Location: user_list.php?error=csrf');
    exit();
}

$id = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
$name = trim((string) ($_POST['full_name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$username = trim((string) ($_POST['username'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$role = str_replace('_', '-', trim((string) ($_POST['role'] ?? '')));
$allowedRoles = ['super-admin', 'camp-admin', 'doctor', 'health-worker', 'citizen'];

if (!$id || $name === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !in_array($role, $allowedRoles, true)) {
    header('Location: user_list.php?error=invalid');
    exit();
}

try {
    $statement = $pdo->prepare(
        'UPDATE users SET full_name = :name, email = :email, username = :username,
         phone = :phone, role = :role WHERE id = :id'
    );
    $statement->execute([
        'name' => $name,
        'email' => $email,
        'username' => $username,
        'phone' => $phone !== '' ? $phone : null,
        'role' => $role,
        'id' => $id,
    ]);
    hmcm_sync_clinical_doctor_profile($pdo, (int) $id, $name, $role, $phone);
    header('Location: user_list.php?msg=updated');
} catch (PDOException $error) {
    $code = $error->getCode() === '23000' ? 'duplicate' : 'database';
    header('Location: user_list.php?error=' . $code);
}
exit();
