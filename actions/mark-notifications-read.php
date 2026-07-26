<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
if (!isset($_SESSION['user_id'])) { http_response_code(401); exit; }
$stmt=$pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=:uid OR user_id IS NULL");
$stmt->execute(['uid'=>(int)$_SESSION['user_id']]);
header('Content-Type: application/json'); echo json_encode(['ok'=>true]);
