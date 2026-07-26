<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    exit('Invalid resource.');
}

$stmt = $pdo->prepare(
    "SELECT id, drive_link
     FROM resources
     WHERE id = :id AND status = 'published'
     LIMIT 1"
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource || !safe_drive_url($resource['drive_link'])) {
    http_response_code(404);
    exit('Resource not found.');
}

$pdo->beginTransaction();
try {
    $pdo->prepare('UPDATE resources SET download_count = download_count + 1 WHERE id = :id')
        ->execute(['id' => $id]);

    $pdo->prepare('INSERT INTO downloads (user_id, resource_id) VALUES (:user_id, :resource_id)')
        ->execute([
            'user_id' => $_SESSION['user_id'] ?? null,
            'resource_id' => $id
        ]);

    $pdo->commit();
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    exit('Unable to record download.');
}

redirect(drive_download_url($resource['drive_link']));
