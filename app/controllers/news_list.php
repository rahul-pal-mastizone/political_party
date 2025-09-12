<?php
// Count
$qCount = $pdo->query("SELECT COUNT(*) c FROM news WHERE status='published' AND (publish_at IS NULL OR publish_at <= NOW())");
$total = (int)$qCount->fetch()['c'];
list($page,$pages,$offset,$perPage) = paginate($total, 8);

// Fetch
$stmt = $pdo->prepare("SELECT id,title,slug,excerpt,featured_image,publish_at FROM news
  WHERE status='published' AND (publish_at IS NULL OR publish_at <= NOW())
  ORDER BY COALESCE(publish_at, created_at) DESC
  LIMIT :o,:l");
$stmt->bindValue(':o', $offset, PDO::PARAM_INT);
$stmt->bindValue(':l', $perPage, PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll();

$seo = ['title'=>'Latest News','description'=>'Recent updates'];
require __DIR__.'/../views/news_list.php';
