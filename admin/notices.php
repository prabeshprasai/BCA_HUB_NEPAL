<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$notices = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC")->fetchAll();
$success = flash('success');
$error = flash('error');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notices</title>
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
                <a class="" href="resources.php">📚 Resources</a>
                <a class="active" href="notices.php">📢 Notices</a>
                <a href="../index.php">🌐 View Website</a>
            </nav>

            <a class="logout-link" href="../logout.php">↪ Logout</a>
        </aside>

        <main class="dashboard-main">
            <header class="dashboard-top">
                <div><small>Announcements</small>
                    <h1>Notices</h1>
                </div>
            </header>

            <?php if ($success): ?><div class="dash-alert success"><?= e($success) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="dash-alert error"><?= e($error) ?></div><?php endif; ?>

            <section class="dashboard-section form-section">
                <div class="section-title">
                    <div><small>Create notice</small>
                        <h2>New announcement</h2>
                    </div>
                </div>

                <form class="admin-form" method="POST" action="../actions/add-notice.php">
                    <div class="admin-grid">
                        <label>Title<input type="text" name="title" required></label>
                        <label>Category<input type="text" name="category" value="General"></label>
                        <label>Status
                            <select name="status">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </label>
                        <label class="checkbox-admin"><input type="checkbox" name="is_important"> Mark as
                            important</label>
                    </div>

                    <label>Description<textarea name="description" rows="5" required></textarea></label>

                    <button class="primary-action" type="submit">Publish Notice</button>
                </form>
            </section>

            <section class="dashboard-section">
                <div class="section-title">
                    <div><small>Published and draft</small>
                        <h2>All notices</h2>
                    </div>
                </div>

                <div class="dashboard-table">
                    <?php foreach ($notices as $notice): ?>
                    <div class="table-row">
                        <span class="file-badge">NOTICES</span>
                        <div class="table-main">
                            <strong><?= e($notice['title']) ?></strong>
                            <small><?= e($notice['category']) ?> ·
                                <?= date('M j, Y', strtotime($notice['created_at'])) ?></small>
                        </div>
                        <span
                            class="status-badge <?= e($notice['status']) ?>"><?= ucfirst(e($notice['status'])) ?></span>
                        <form method="POST" action="../actions/delete-notice.php"
                            onsubmit="return confirm('Delete this notice?')">
                            <input type="hidden" name="id" value="<?= (int) $notice['id'] ?>">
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