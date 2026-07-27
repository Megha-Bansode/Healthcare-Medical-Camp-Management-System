<?php
declare(strict_types=1);

require_once __DIR__ . '/role_sidebar.php';

$currentDirectory = basename(dirname((string) ($_SERVER['PHP_SELF'] ?? '')));
$activeKey = match ($currentDirectory) {
    'dashboard' => 'dashboard',
    'users' => 'users',
    'centers' => 'centers',
    'monitoring' => hmcm_normalized_session_role() === 'camp-admin' ? 'monitoring' : 'camps',
    'settings' => 'settings',
    'patients' => 'patients',
    'appointments' => 'appointments',
    'camps' => 'camps',
    default => '',
};

render_role_sidebar($activeKey);
