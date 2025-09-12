<?php
require __DIR__ . '/../app/config.php';
require __DIR__ . '/../app/db.php';

$db = $pdo->query('SELECT DATABASE() as db')->fetch()['db'] ?? '(none)';
echo "Connected DB: {$db}\n";

$row = $pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email=? LIMIT 1');
$row->execute(['admin@example.com']);
$user = $row->fetch();

if(!$user){
  echo "\nUser not found.\n";
  exit;
}

echo "\nUser row exists for admin@example.com\n";
echo "Password hash starts: ".substr($user['password'],0,20)."...\n";

$ok = password_verify('admin123', $user['password']);
echo "\nTesting password 'admin123' => ".($ok ? "MATCH ✅" : "NO MATCH ❌")."\n";
