<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();

$pdo = db();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = [
  'title' => '', 'slug' => '', 'excerpt' => '', 'content' => '', 'image' => '', 'video_url' => '',
  'type' => 'text', 'category_id' => null, 'section_key' => null, 'is_published' => 1
];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
    $stmt->execute([$id]);
    $post = $stmt->fetch() ?: $post;
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$sections = $pdo->query('SELECT * FROM sections ORDER BY position')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $video_url = trim($_POST['video_url'] ?? '');
    $type = $_POST['type'] ?? 'text';
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $section_key = $_POST['section_key'] ?? null;
    $is_published = isset($_POST['is_published']) ? 1 : 0;

    try {
        $image = $post['image'] ?? null;
        $uploaded = handle_upload('image');
        if ($uploaded) { $image = $uploaded; }
    } catch (Throwable $e) {
        $image = $post['image'] ?? null; // ignore upload if invalid
    }

    if ($id) {
        $stmt = $pdo->prepare('UPDATE posts SET title=?, slug=?, excerpt=?, content=?, image=?, video_url=?, type=?, category_id=?, section_key=?, is_published=?, updated_at=? WHERE id=?');
        $stmt->execute([$title,$slug,$excerpt,$content,$image,$video_url,$type,$category_id,$section_key,$is_published,db_now(),$id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO posts (title, slug, excerpt, content, image, video_url, type, category_id, section_key, is_published, published_at, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([$title,$slug,$excerpt,$content,$image,$video_url,$type,$category_id,$section_key,$is_published,db_now(),db_now(),db_now()]);
        $id = (int)$pdo->lastInsertId();
    }
    header('Location: /admin/posts.php');
    exit;
}

?><!doctype html>
<html lang="en"><head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $id ? 'Edit' : 'New' ?> Post</title>
  <link rel="stylesheet" href="/styles/admin.css">
</head>
<body>
<header class="admin-header"><h1><?= $id ? 'Edit' : 'New' ?> Post</h1><nav><a href="/admin/posts.php">Back</a></nav></header>
<main class="admin-main">
  <form method="post" enctype="multipart/form-data" class="card">
    <label>Title<input name="title" value="<?= e($post['title'] ?? '') ?>" required></label>
    <label>Slug<input name="slug" value="<?= e($post['slug'] ?? '') ?>" required></label>
    <label>Section
      <select name="section_key" required>
        <option value="">-- choose section --</option>
        <?php foreach ($sections as $s): ?>
          <option value="<?= e($s['key']) ?>" <?= ($post['section_key'] ?? '') === $s['key'] ? 'selected' : '' ?>><?= e($s['title']) ?> (<?= e($s['key']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Type
      <select name="type">
        <option value="text" <?= ($post['type'] ?? '')==='text'?'selected':'' ?>>Text</option>
        <option value="image" <?= ($post['type'] ?? '')==='image'?'selected':'' ?>>Image</option>
        <option value="video" <?= ($post['type'] ?? '')==='video'?'selected':'' ?>>Video</option>
      </select>
    </label>
    <label>Category
      <select name="category_id">
        <option value="">-- none --</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= (int)($post['category_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Excerpt<textarea name="excerpt" rows="3"><?= e($post['excerpt'] ?? '') ?></textarea></label>
    <label>Content<textarea name="content" rows="7"><?= e($post['content'] ?? '') ?></textarea></label>
    <label>Video URL<input name="video_url" value="<?= e($post['video_url'] ?? '') ?>"></label>
    <label>Image<input type="file" name="image" accept="image/*"></label>
    <?php if (!empty($post['image'])): ?><p>Current Image: <a target="_blank" href="/uploads/<?= e($post['image']) ?>">view</a></p><?php endif; ?>
    <label><input type="checkbox" name="is_published" value="1" <?= ($post['is_published'] ?? 1)?'checked':'' ?>> Published</label>
    <button type="submit">Save</button>
  </form>
</main>
</body></html>

