<?php
declare(strict_types=1);

require_once '../../config/database.php';
require_once '../../includes/session.php';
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
$status = ($_POST['status'] ?? '') === 'Active' ? 'Active' : 'Inactive';

if (!$id || $id === (int) ($_SESSION['user_id'] ?? 0)) {
    header('Location: user_list.php?error=self_status');
    exit();
}

$statement = $pdo->prepare('UPDATE users SET status = :status WHERE id = :id');
$statement->execute(['status' => $status, 'id' => $id]);
header('Location: user_list.php?msg=' . ($status === 'Active' ? 'activated' : 'deactivated'));
exit();
