<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/admin-auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $pdo->prepare('DELETE FROM resources WHERE id = :id')->execute(['id' => $id]);
    flash('success', 'Resource deleted.');
}

redirect('../admin/resources.php');
