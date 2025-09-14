<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();
$pdo = db();

if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare('DELETE FROM links WHERE id = ?');
    $stmt->execute([(int)$_GET['id']]);
    header('Location: /admin/links.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $label = trim($_POST['label'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $area = $_POST['area'] ?? 'quick_links';
    $position = (int)($_POST['position'] ?? 0);
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare('UPDATE links SET label=?, url=?, area=?, position=? WHERE id=?');
        $stmt->execute([$label,$url,$area,$position,$id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO links (label,url,area,position) VALUES (?,?,?,?)');
        $stmt->execute([$label,$url,$area,$position]);
    }
    header('Location: /admin/links.php');
    exit;
}

$areas = ['quick_links'=>'Quick Links','footer'=>'Footer','social'=>'Social'];
$links = $pdo->query('SELECT * FROM links ORDER BY area, position, id')->fetchAll();
?><!doctype html>
<html lang="en"><head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Links</title>
  <link rel="stylesheet" href="/styles/admin.css">
</head>
<body>
<header class="admin-header"><h1>Links</h1><nav><a href="/admin/">Dashboard</a></nav></header>
<main class="admin-main">
  <form method="post" class="card">
    <h2>Add / Edit Link</h2>
    <input type="hidden" name="id" value="<?= (int)($_GET['id'] ?? 0) ?>">
    <?php $edit = null; if (!empty($_GET['id'])) { $s=$pdo->prepare('SELECT * FROM links WHERE id=?'); $s->execute([(int)$_GET['id']]); $edit=$s->fetch(); } ?>
    <label>Label<input name="label" value="<?= e($edit['label'] ?? '') ?>" required></label>
    <label>URL<input name="url" value="<?= e($edit['url'] ?? '') ?>" required></label>
    <label>Area
      <select name="area">
        <?php foreach ($areas as $k=>$v): ?><option value="<?= e($k) ?>" <?= ($edit['area'] ?? 'quick_links')===$k?'selected':'' ?>><?= e($v) ?></option><?php endforeach; ?>
      </select>
    </label>
    <label>Position<input type="number" name="position" value="<?= (int)($edit['position'] ?? 0) ?>"></label>
    <button type="submit">Save</button>
  </form>

  <table style="margin-top:16px">
    <thead><tr><th>Area</th><th>Label</th><th>URL</th><th>Position</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($links as $l): ?>
      <tr>
        <td><?= e($l['area']) ?></td>
        <td><?= e($l['label']) ?></td>
        <td><?= e($l['url']) ?></td>
        <td><?= (int)$l['position'] ?></td>
        <td class="actions">
          <a href="/admin/links.php?id=<?= (int)$l['id'] ?>">Edit</a>
          <a href="/admin/links.php?action=delete&id=<?= (int)$l['id'] ?>" onclick="return confirm('Delete link?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body></html>

