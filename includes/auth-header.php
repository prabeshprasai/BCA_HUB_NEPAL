<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/helpers.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'BCA Hub Nepal') ?></title>
    <script>
    try {
        const t = localStorage.getItem("bcaHubTheme");
        if (t === "dark" || (!t && matchMedia("(prefers-color-scheme: dark)").matches)) document.documentElement
            .setAttribute("data-theme", "dark")
    } catch (e) {}
    </script>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>

<body>