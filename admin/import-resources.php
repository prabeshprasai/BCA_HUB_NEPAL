<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
$success = flash('success');
$error = flash('error'); ?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <title>Bulk Import</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>
    <main class="dashboard-main"><a href="resources.php">← Resources</a>
        <section class="dashboard-section form-section">
            <h1>Bulk Import Resources</h1><?php if ($success): ?>
                <div class="dash-alert success"><?= e($success) ?></div><?php endif; ?><?php if ($error): ?>
                <div class="dash-alert error"><?= e($error) ?></div><?php endif; ?>
            <p>Upload a UTF-8 CSV exported from Excel. Required columns:</p>
            <code>title,description,resource_type,syllabus_version,semester,subject_code,subject_name,exam_year,drive_link,status</code>
            <form method="post" enctype="multipart/form-data" action="../actions/import-resources.php"
                class="admin-form"><input type="file" name="csv" accept=".csv,text/csv" required><button
                    class="primary-action">Import CSV</button></form><a href="../database/resource-template.csv"
                download>Download CSV template</a>
        </section>
    </main>
</body>

</html>