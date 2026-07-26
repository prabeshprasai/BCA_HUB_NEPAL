<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
$q = trim($_GET['q'] ?? '');
if (mb_strlen($q) < 2) { echo json_encode([]); exit; }
$stmt = $pdo->prepare("SELECT id, title, subject_name, subject_code, resource_type FROM resources WHERE status='published' AND (title LIKE :t OR subject_name LIKE :s OR subject_code LIKE :c) ORDER BY download_count DESC, title ASC LIMIT 8");
$v='%'.$q.'%';
$stmt->execute(['t'=>$v,'s'=>$v,'c'=>$v]);
echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);
