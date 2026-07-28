<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'login']);
    exit;
}
$stmt = $pdo->prepare("SELECT id,title,message,link,type,is_read,created_at FROM notifications WHERE user_id IS NULL OR user_id=:uid ORDER BY created_at DESC LIMIT 15");
$stmt->execute(['uid' => (int) $_SESSION['user_id']]);
$items = $stmt->fetchAll();
$unread = 0;
foreach ($items as $i) {
    if (!(int) $i['is_read'])
        $unread++;
}
echo json_encode(['unread' => $unread, 'items' => $items], JSON_UNESCAPED_UNICODE);