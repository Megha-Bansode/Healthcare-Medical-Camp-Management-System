<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'SwasthyaSetu';
$activePublicPage = $activePublicPage ?? '';
$publicBasePath = $publicBasePath ?? '';
?>
<!doctype html>
<html lang="en" class="public-ui">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SwasthyaSetu Healthcare and Medical Camp Management System">
    <meta name="color-scheme" content="light">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= htmlspecialchars($publicBasePath, ENT_QUOTES, 'UTF-8') ?>assets/css/public-landing.css?v=20260723" rel="stylesheet">
</head>
<body class="public-page">
<a class="public-skip-link" href="#mainContent">Skip to main content</a>
<header class="public-header" id="publicHeader">
    <div class="public-shell public-header-inner">
        <a class="public-brand" href="<?= htmlspecialchars($publicBasePath, ENT_QUOTES, 'UTF-8') ?>index.php" aria-label="SwasthyaSetu home">
            <span><img src="<?= htmlspecialchars($publicBasePath, ENT_QUOTES, 'UTF-8') ?>assets/images/clinical/swasthya-setu-3d.png" alt=""></span>
            <strong>SwasthyaSetu<small>Healthcare & Medical Camps</small></strong>
        </a>
        <button class="public-menu-toggle" type="button" aria-expanded="false" aria-controls="publicNavigation" aria-label="Open navigation"><i class="fa-solid fa-bars"></i></button>
        <nav class="public-navigation" id="publicNavigation" aria-label="Main navigation">
            <a href="<?= htmlspecialchars($publicBasePath, ENT_QUOTES, 'UTF-8') ?>index.php#about">About</a>
            <a href="<?= htmlspecialchars($publicBasePath, ENT_QUOTES, 'UTF-8') ?>index.php#services">Services</a>
            <a href="<?= htmlspecialchars($publicBasePath, ENT_QUOTES, 'UTF-8') ?>index.php#upcoming-camps">Medical Camps</a>
            <a href="<?= htmlspecialchars($publicBasePath, ENT_QUOTES, 'UTF-8') ?>index.php#awareness">Health Awareness</a>
            <a href="<?= htmlspecialchars($publicBasePath, ENT_QUOTES, 'UTF-8') ?>index.php#contact">Contact</a>
            <a class="public-login-link" href="<?= htmlspecialchars($publicBasePath, ENT_QUOTES, 'UTF-8') ?>modules/authentication/login.php"><i class="fa-regular fa-user"></i> Login</a>
        </nav>
    </div>
</header>
