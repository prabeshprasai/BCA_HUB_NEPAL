<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
$pageTitle = 'Trending Resources | BCA Hub Nepal';
$base = '';
$items = $pdo->query("SELECT r.*,COALESCE(AVG(rt.rating),0) avg_rating,COUNT(DISTINCT rt.id) rating_count,(r.download_count*3+r.view_count+COUNT(DISTINCT sr.id)*2) trend_score FROM resources r LEFT JOIN ratings rt ON rt.resource_id=r.id AND rt.status='published' LEFT JOIN saved_resources sr ON sr.resource_id=r.id WHERE r.status='published' GROUP BY r.id ORDER BY trend_score DESC, r.created_at DESC LIMIT 30")->fetchAll();
require __DIR__ . '/includes/public-header.php'; ?>
<main>
    <section class="page-hero">
        <div class="container"><span class="badge">Popular now</span>
            <h1>Trending Resources</h1>
            <p>Most viewed, downloaded, saved and highly rated resources.</p>
        </div>
    </section>
    <section class="section">
        <div class="container resource-grid"><?php foreach ($items as $r): ?>
                <article class="resource-card"><span class="type-badge"><?= e(resource_label($r['resource_type'])) ?></span>
                    <h3><?= e($r['title']) ?></h3>
                    <p><?= e($r['subject_name']) ?> · Semester <?= (int) $r['semester'] ?></p>
                    <div class="resource-stats"><span>⭐ <?= number_format((float) $r['avg_rating'], 1) ?></span><span>👁
                            <?= (int) $r['view_count'] ?></span><span>⬇ <?= (int) $r['download_count'] ?></span></div><a
                        class="btn btn-primary" href="resource.php?id=<?= (int) $r['id'] ?>">Open details</a>
                </article><?php endforeach; ?>
        </div>
    </section>
</main><?php require __DIR__ . '/includes/public-footer.php'; ?>