<?php
declare(strict_types=1);

require_once __DIR__ . '/authenticated_layout.php';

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
?>
<!doctype html>
<html lang="en"<?= isset($htmlClass) ? ' class="' . htmlspecialchars($htmlClass, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') . ' | ' : '' ?>SwasthyaSetu Authenticated Workspace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css?v=2.0" rel="stylesheet">
    <link href="../../assets/css/superadmin.css?v=5" rel="stylesheet">
    <link href="../../assets/css/clinical-overlay.css?v=1.5" rel="stylesheet">
    <link href="../../assets/css/doctor-portal.css?v=20260724-8" rel="stylesheet">
    <link href="../../assets/css/medservices-app.css?v=20260726-1" rel="stylesheet">
    <?php if (isset($extraStylesHtml)) echo $extraStylesHtml; ?>
</head>
<body<?= isset($bodyClass) ? ' class="' . htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
<div class="app-wrapper authenticated-app-wrapper">
    <?php render_role_sidebar($activeKey); ?>
    <main class="main-content authenticated-main-content">
        <?php
        $searchPlaceholder = $topbarSearchPlaceholder ?? 'Search this workspace…';
        $searchId = $topbarSearchId ?? 'legacyWorkspaceSearch';
        $searchValue = $topbarSearchValue ?? '';
        $searchAction = $topbarSearchAction ?? '';
        auth_render_topbar($searchPlaceholder, $searchId, $searchValue, $searchAction);
        ?>
        <div class="content-body authenticated-content-body">
