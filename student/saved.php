<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/student-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$stmt = $pdo->prepare(
    "SELECT r.*
     FROM saved_resources s
     JOIN resources r ON r.id = s.resource_id
     WHERE s.user_id = :user_id
     ORDER BY s.saved_at DESC"
);

$stmt->execute(['user_id' => $_SESSION['user_id']]);
$resources = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Saved Resources</title>
<script>try{const t=localStorage.getItem("bcaHubTheme");if(t==="dark"||(!t&&matchMedia("(prefers-color-scheme: dark)").matches))document.documentElement.setAttribute("data-theme","dark")}catch(e){}</script>
<link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="dashboard-layout">

<aside class="sidebar">
    <a class="dash-brand" href="../index.php">
        <span>B</span>
        <div><strong>BCA Hub Nepal</strong><small>Student Portal</small></div>
    </a>

    <nav>
        <a class="" href="dashboard.php">▦ Dashboard</a>
        <a class="active" href="saved.php">♡ Saved Resources</a>
        <a href="../notes.php">📘 Notes</a>
        <a href="../labsheets.php">💻 Lab Sheets</a>
        <a href="../past-questions.php">📝 Past Questions</a>
        <a href="../cover-generator.php">📄 Cover Generator</a>
        <a href="../gpa-calculator.php">📊 GPA Calculator</a>
        <a href="../cgpa-calculator.php">🎓 CGPA Calculator</a>
        <a href="../notices.php">📢 Notices</a>
    </nav>

    <a class="logout-link" href="../logout.php">↪ Logout</a>
</aside>

<main class="dashboard-main">
<header class="dashboard-top">
    <div><small>Your collection</small><h1>Saved Resources</h1></div>
</header>

<section class="dashboard-section">
    <?php if ($resources === []): ?>
        <div class="dashboard-empty"><span>♡</span><h2>No saved resources</h2><p>Save resources while browsing notes, lab sheets, or past questions.</p></div>
    <?php else: ?>
        <div class="dashboard-table">
            <?php foreach ($resources as $resource): ?>
            <div class="table-row">
                <span class="file-badge"><?= strtoupper(substr(resource_label($resource['resource_type']), 0, 3)) ?></span>
                <div class="table-main">
                    <strong><?= e($resource['title']) ?></strong>
                    <small>Semester <?= (int) $resource['semester'] ?> · <?= ucfirst(e($resource['syllabus_version'])) ?> syllabus · <?= e($resource['subject_name']) ?></small>
                </div>
                <a href="../actions/open-resource.php?id=<?= (int) $resource['id'] ?>" target="_blank">View</a>
                <a href="../actions/download-resource.php?id=<?= (int) $resource['id'] ?>">Download</a>
                <form method="POST" action="../actions/unsave-resource.php">
                    <input type="hidden" name="resource_id" value="<?= (int) $resource['id'] ?>">
                    <button class="danger-link" type="submit">Remove</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
</main>
</div>
<script src="../assets/js/dark-mode.js"></script>
</body>
</html>
