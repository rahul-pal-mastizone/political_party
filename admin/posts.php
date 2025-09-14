<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();

$pdo = db();

if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
    $stmt->execute([(int)$_GET['id']]);
    header('Location: /admin/posts.php');
    exit;
}

$posts = $pdo->query('SELECT p.*, c.name as category_name FROM posts p LEFT JOIN categories c ON c.id = p.category_id ORDER BY id DESC LIMIT 200')->fetchAll();
?><!doctype html>
<html lang="en"><head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Posts</title>
  <link rel="stylesheet" href="/styles/admin.css">
</head>
<body>
<header class="admin-header"><h1>Posts</h1><nav><a href="/admin/">Dashboard</a> | <a href="/admin/post_edit.php">New Post</a></nav></header>
<main class="admin-main">
  <table>
    <thead><tr><th>ID</th><th>Title</th><th>Section</th><th>Type</th><th>Category</th><th>Published</th><th class="actions">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($posts as $p): ?>
        <tr>
          <td><?= (int)$p['id'] ?></td>
          <td><?= e($p['title']) ?></td>
          <td><?= e($p['section_key'] ?? '') ?></td>
          <td><?= e($p['type']) ?></td>
          <td><?= e($p['category_name'] ?? '') ?></td>
          <td><?= $p['is_published'] ? 'Yes' : 'No' ?></td>
          <td class="actions">
            <a href="/admin/post_edit.php?id=<?= (int)$p['id'] ?>">Edit</a>
            <a href="/admin/posts.php?action=delete&id=<?= (int)$p['id'] ?>" onclick="return confirm('Delete this post?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body></html>

