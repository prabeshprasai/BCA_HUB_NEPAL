<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$pageTitle = 'Notices | BCA Hub Nepal';
$base = '';

$notices = $pdo->query(
    "SELECT * FROM notices
     WHERE status = 'published'
     ORDER BY is_important DESC, created_at DESC"
)->fetchAll();

require __DIR__ . '/includes/public-header.php';
?>
<main>
<section class="page-hero">
    <div class="container">
        <span class="badge">Stay updated</span>
        <h1>Notices and announcements</h1>
        <p>Important updates for students and platform users.</p>
    </div>
</section>

<section class="section">
    <div class="container notice-list">
        <?php if ($notices === []): ?>
            <div class="empty-state">
                <span>📢</span>
                <h2>No notices yet</h2>
                <p>New announcements will appear here.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($notices as $notice): ?>
        <article class="notice-card <?= (int) $notice['is_important'] === 1 ? 'important' : '' ?>">
            <div>
                <span class="type-badge"><?= e($notice['category']) ?></span>
                <?php if ((int) $notice['is_important'] === 1): ?>
                    <span class="important-badge">Important</span>
                <?php endif; ?>
            </div>
            <h2><?= e($notice['title']) ?></h2>
            <p><?= nl2br(e($notice['description'])) ?></p>
            <small><?= date('F j, Y', strtotime($notice['created_at'])) ?></small>
        </article>
        <?php endforeach; ?>
    </div>
</section>
</main>
<?php require __DIR__ . '/includes/public-footer.php'; ?>
