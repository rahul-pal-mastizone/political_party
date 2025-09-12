<?php
$stmt = $pdo->query("SELECT * FROM news WHERE status='published' ORDER BY publish_at DESC LIMIT 10");
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../views/news_list.php';
