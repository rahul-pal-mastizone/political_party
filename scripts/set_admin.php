<?php
require __DIR__ . '/../app/config.php';
require __DIR__ . '/../app/db.php';

$email = 'admin@example.com';
$hash  = password_hash('admin123', PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name,email,password,role)
        VALUES ('Admin', ?, ?, 'admin')
        ON DUPLICATE KEY UPDATE password=VALUES(password), role='admin'";
$pdo->prepare($sql)->execute([$email, $hash]);

echo "Admin user ready: {$email} / admin123";
