<?php
declare(strict_types=1);

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helpers.php';

if (!isset($_SESSION['user_id'])) {
    flash('error', 'Please login first.');
    redirect('../login.php');
}

if (($_SESSION['role'] ?? '') !== 'student') {
    http_response_code(403);
    exit('Student access only.');
}

if (($_SESSION['status'] ?? '') !== 'approved') {
    redirect('../approval-status.php');
}
