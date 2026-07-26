<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$email = 'admin@bcahubnepal.com';

$check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$check->execute(['email' => $email]);

if ($check->fetch()) {
    exit('Admin already exists. Delete this file for security.');
}

$stmt = $pdo->prepare(
    'INSERT INTO users
    (full_name, email, password, college, semester, role, status, approved_at)
    VALUES
    (:full_name, :email, :password, :college, :semester, :role, :status, NOW())'
);

$stmt->execute([
    'full_name' => 'BCA Hub Administrator',
    'email' => $email,
    'password' => password_hash('Admin@12345', PASSWORD_DEFAULT),
    'college' => 'BCA Hub Nepal',
    'semester' => 1,
    'role' => 'admin',
    'status' => 'approved'
]);

echo 'Admin created successfully.<br>Email: admin@bcahubnepal.com<br>Password: Admin@12345<br><br>Delete create-admin.php now.';
