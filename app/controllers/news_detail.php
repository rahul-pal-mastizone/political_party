<?php
$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT n.*, u.name as author_name FROM news n
  LEFT JOIN users u ON u.id=n.author_id
  WHERE slug = :slug AND status='published' AND (publish_at IS NULL OR publish_at <= NOW()) LIMIT 1");
$stmt->execute([':slug'=>$slug]);
$news = $stmt->fetch();
if (!$news){ http_response_code(404); exit('News not found'); }

$seo = [
  'title' => $news['seo_title'] ?: $news['title'],
  'description' => $news['seo_description'] ?: mb_substr(strip_tags($news['excerpt'] ?: $news['body']),0,150),
  'image' => $news['featured_image'] ? UPLOAD_URL.'/'.$news['featured_image'] : null
];

require __DIR__.'/../views/news_detail.php';
