<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/helpers.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit('Resource not found');
}
$stmt = $pdo->prepare("SELECT r.*,u.full_name uploader, COALESCE(AVG(rt.rating),0) avg_rating, COUNT(DISTINCT rt.id) rating_count FROM resources r JOIN users u ON u.id=r.uploaded_by LEFT JOIN ratings rt ON rt.resource_id=r.id AND rt.status='published' WHERE r.id=:id AND r.status='published' GROUP BY r.id");
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    http_response_code(404);
    exit('Resource not found');
}
$comments = $pdo->prepare("SELECT c.*,u.full_name FROM comments c JOIN users u ON u.id=c.user_id WHERE c.resource_id=:id AND c.status='published' ORDER BY c.created_at DESC");
$comments->execute(['id' => $id]);
$comments = $comments->fetchAll();
$reviews = $pdo->prepare("SELECT rt.*,u.full_name FROM ratings rt JOIN users u ON u.id=rt.user_id WHERE rt.resource_id=:id AND rt.status='published' ORDER BY rt.created_at DESC");
$reviews->execute(['id' => $id]);
$reviews = $reviews->fetchAll();
$pageTitle = $resource['title'] . ' | BCA Hub Nepal';
$base = '';
require __DIR__ . '/includes/public-header.php';
?>
<main>
    <section class="section">
        <div class="container resource-detail"><a href="javascript:history.back()">← Back</a>
            <h1><?= e($resource['title']) ?></h1>
            <p><?= e($resource['description'] ?: 'No description provided.') ?></p>
            <div class="resource-stats"><span>⭐ <?= number_format((float) $resource['avg_rating'], 1) ?>
                    (<?= (int) $resource['rating_count'] ?>)</span><span>👁
                    <?= (int) $resource['view_count'] ?></span><span>⬇ <?= (int) $resource['download_count'] ?></span>
            </div>
            <div class="card-actions"><a class="btn btn-primary"
                    href="actions/download-resource.php?id=<?= $id ?>">Download</a></div>
            <h2>PDF Preview</h2><iframe class="pdf-preview" src="<?= e(drive_preview_url($resource['drive_link'])) ?>"
                loading="lazy" allow="autoplay"></iframe>
            <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'student'): ?>
            <section class="community-grid">
                <form method="post" action="actions/rate-resource.php" class="panel">
                    <h2>Rate this resource</h2><select name="rating" required><?php for ($i = 5; $i >= 1; $i--): ?>
                        <option value="<?= $i ?>"><?= $i ?> star<?= $i === 1 ? '' : 's' ?></option><?php endfor; ?>
                    </select><textarea name="review" placeholder="Write an optional review"></textarea><input
                        type="hidden" name="resource_id" value="<?= $id ?>"><button class="btn btn-primary">Submit
                        rating</button>
                </form>
                <form method="post" action="actions/add-comment.php" class="panel">
                    <h2>Ask or comment</h2><textarea name="body" required
                        placeholder="Write your question or comment"></textarea><input type="hidden" name="resource_id"
                        value="<?= $id ?>"><button class="btn btn-primary">Post</button>
                </form>
            </section><?php endif; ?>
            <h2>Reviews</h2><?php foreach ($reviews as $r): ?>
            <article class="panel"><strong><?= e($r['full_name']) ?> ·
                    <?= str_repeat('★', (int) $r['rating']) ?></strong>
                <p><?= e($r['review']) ?></p>
            </article><?php endforeach; ?>
            <h2>Student Q&A</h2><?php foreach ($comments as $c): ?>
            <article class="panel"><strong><?= e($c['full_name']) ?></strong>
                <p><?= e($c['body']) ?></p><small><?= e($c['created_at']) ?></small>
            </article><?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/public-footer.php'; ?>