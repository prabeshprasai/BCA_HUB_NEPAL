<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/helpers.php';

$base = $base ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BCA Hub Nepal resources for TU BCA students.">
    <title><?= e($pageTitle ?? 'BCA Hub Nepal') ?></title>
    <script>try{const t=localStorage.getItem("bcaHubTheme");if(t==="dark"||(!t&&matchMedia("(prefers-color-scheme: dark)").matches))document.documentElement.setAttribute("data-theme","dark")}catch(e){}</script>
    <link rel="manifest" href="<?= e($base) ?>manifest.webmanifest">
    <meta name="theme-color" content="#2563eb">
    <link rel="stylesheet" href="<?= e($base) ?>assets/css/style.css">
    <script>window.BCA_BASE=<?= json_encode($base) ?>;</script>
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e($base) ?>index.php">
            <span class="brand-mark">B</span>
            <span><strong>BCA Hub Nepal</strong><small>TU BCA Learning Platform</small></span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Open navigation">☰</button>

        <nav class="main-nav" id="mainNav">
            <a href="<?= e($base) ?>index.php">Home</a>
            <a href="<?= e($base) ?>notes.php">Notes</a>
            <a href="<?= e($base) ?>labsheets.php">Lab Sheets</a>
            <a href="<?= e($base) ?>past-questions.php">Past Questions</a>
            <a href="<?= e($base) ?>cover-generator.php">Cover Page</a>
            <a href="<?= e($base) ?>gpa-calculator.php">GPA</a>
            <a href="<?= e($base) ?>notices.php">Notices</a>
            <a href="<?= e($base) ?>trending.php">Trending</a>
        </nav>

        <div class="nav-actions">
            <?php if (isset($_SESSION['user_id'])): ?><button class="notification-bell" type="button" data-notification-bell>🔔<span class="notification-count" hidden>0</span></button><div class="notification-panel" data-notification-panel hidden></div><?php endif; ?>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a class="btn btn-light" href="<?= e($base) ?><?= ($_SESSION['role'] ?? '') === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php' ?>">Dashboard</a>
                <a class="btn btn-primary" href="<?= e($base) ?>logout.php">Logout</a>
            <?php else: ?>
                <a class="btn btn-light" href="<?= e($base) ?>login.php">Login</a>
                <a class="btn btn-primary" href="<?= e($base) ?>register.php">Join Free</a>
            <?php endif; ?>
        </div>
    </div>
</header>
