<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$resources = $pdo->query(
    "SELECT r.*, u.full_name uploader
     FROM resources r
     JOIN users u ON u.id = r.uploaded_by
     ORDER BY r.created_at DESC"
)->fetchAll();

$success = flash('success');
$error = flash('error');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Resources</title>
    <script>
    try {
        const t = localStorage.getItem("bcaHubTheme");
        if (t === "dark" || (!t && matchMedia("(prefers-color-scheme: dark)").matches)) document.documentElement
            .setAttribute("data-theme", "dark")
    } catch (e) {}
    </script>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>
    <div class="dashboard-layout">

        <aside class="sidebar">
            <a class="dash-brand" href="../index.php">
                <span>B</span>
                <div><strong>BCA Hub Nepal</strong><small>Admin Portal</small></div>
            </a>

            <nav>
                <a class="" href="dashboard.php">▦ Dashboard</a>
                <a class="" href="students.php">👥 Students</a>
                <a class="active" href="resources.php">📚 Resources</a>
                <a class="" href="notices.php">📢 Notices</a>
                <a href="../index.php">🌐 View Website</a>
            </nav>

            <a class="logout-link" href="../logout.php">↪ Logout</a>
        </aside>

        <main class="dashboard-main">
            <header class="dashboard-top">
                <div><small>Content management</small>
                    <h1>Resources</h1>
                </div>
            </header>

            <?php if ($success): ?>
            <div class="dash-alert success"><?= e($success) ?></div><?php endif; ?>
            <?php if ($error): ?>
            <div class="dash-alert error"><?= e($error) ?></div><?php endif; ?>

            <section class="dashboard-section form-section">
                <div class="section-title">
                    <div><small>Add content</small>
                        <h2>New resource</h2>
                    </div><a href="import-resources.php">Bulk import CSV →</a>
                </div>

                <form class="admin-form" method="POST" action="../actions/add-resource.php">
                    <div class="admin-grid">
                        <label>Title<input type="text" name="title" required></label>

                        <label>Resource type
                            <select name="resource_type" required>
                                <option value="note">Notes</option>
                                <option value="lab_sheet">Lab Sheet</option>
                                <option value="past_question">Past Question</option>
                            </select>
                        </label>

                        <label>Syllabus version
                            <select name="syllabus_version" required>
                                <option value="new">New syllabus</option>
                                <option value="old">Old syllabus</option>
                            </select>
                        </label>

                        <label>Semester
                            <select name="semester" required>
                                <?php for ($i = 1; $i <= 8; $i++): ?>
                                <option value="<?= $i ?>">Semester <?= $i ?></option><?php endfor; ?>
                            </select>
                        </label>

                        <label>Subject code<input type="text" name="subject_code"
                                placeholder="Example: CACS101"></label>
                        <label>Subject name<input type="text" name="subject_name" required></label>
                        <label>Exam year<input type="text" name="exam_year" placeholder="Example: 2081"></label>
                        <label>Status
                            <select name="status">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </label>
                    </div>

                    <label>Description<textarea name="description" rows="4"></textarea></label>
                    <label>Google Drive link<input type="url" name="drive_link"
                            placeholder="https://drive.google.com/file/d/..." required></label>

                    <button class="primary-action" type="submit">Add Resource</button>
                </form>
            </section>

            <section class="dashboard-section">
                <div class="section-title">
                    <div><small>Library</small>
                        <h2>All resources</h2>
                    </div>
                </div>

                <div class="dashboard-table">
                    <?php foreach ($resources as $resource): ?>
                    <div class="table-row resource-admin-row">
                        <span
                            class="file-badge"><?= strtoupper(substr(resource_label($resource['resource_type']), 0, 5)) ?></span>
                        <div class="table-main">
                            <strong><?= e($resource['title']) ?></strong>
                            <small>Semester <?= (int) $resource['semester'] ?> ·
                                <?= ucfirst(e($resource['syllabus_version'])) ?> syllabus ·
                                <?= e($resource['subject_name']) ?> · <?= (int) $resource['view_count'] ?> views ·
                                <?= (int) $resource['download_count'] ?> downloads</small>
                        </div>
                        <span
                            class="status-badge <?= e($resource['status']) ?>"><?= ucfirst(e($resource['status'])) ?></span>
                        <a href="<?= e($resource['drive_link']) ?>" target="_blank">Open</a>
                        <form method="POST" action="../actions/delete-resource.php"
                            onsubmit="return confirm('Delete this resource?')">
                            <input type="hidden" name="id" value="<?= (int) $resource['id'] ?>">
                            <button class="danger-link" type="submit">Delete</button>
                        </form>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>
    </div>
    <script src="../assets/js/dark-mode.js"></script>
</body>

</html>