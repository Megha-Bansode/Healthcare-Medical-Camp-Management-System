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

$name = trim((string) ($_POST['full_name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$username = trim((string) ($_POST['username'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$role = str_replace('_', '-', trim((string) ($_POST['role'] ?? '')));
$password = (string) ($_POST['password'] ?? '');
$allowedRoles = ['super-admin', 'camp-admin', 'doctor', 'health-worker', 'citizen'];

if ($name === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !in_array($role, $allowedRoles, true) || strlen($password) < 8) {
    header('Location: user_list.php?error=invalid');
    exit();
}

try {
    $statement = $pdo->prepare(
        'INSERT INTO users (full_name, email, username, phone, password_hash, role, status)
         VALUES (:name, :email, :username, :phone, :password_hash, :role, "Active")'
    );
    $statement->execute([
        'name' => $name,
        'email' => $email,
        'username' => $username,
        'phone' => $phone !== '' ? $phone : null,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
    ]);
    hmcm_sync_clinical_doctor_profile($pdo, (int) $pdo->lastInsertId(), $name, $role, $phone);
    header('Location: user_list.php?msg=created');
} catch (PDOException $error) {
    $code = $error->getCode() === '23000' ? 'duplicate' : 'database';
    header('Location: user_list.php?error=' . $code);
}
exit();
