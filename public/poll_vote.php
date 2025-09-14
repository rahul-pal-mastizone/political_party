<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /');
    exit;
}

$optionId = isset($_POST['option_id']) ? (int)$_POST['option_id'] : 0;
if ($optionId > 0) {
    $stmt = db()->prepare('UPDATE poll_options SET votes = votes + 1 WHERE id = ?');
    $stmt->execute([$optionId]);
}
header('Location: /');
exit;

