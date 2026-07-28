<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
$daily = $pdo->query("SELECT DATE(downloaded_at) day,COUNT(*) total FROM downloads WHERE downloaded_at>=DATE_SUB(CURDATE(),INTERVAL 13 DAY) GROUP BY DATE(downloaded_at) ORDER BY day")->fetchAll();
$types = $pdo->query("SELECT resource_type,COUNT(*) total FROM resources GROUP BY resource_type")->fetchAll();
echo json_encode(['daily' => $daily, 'types' => $types]);