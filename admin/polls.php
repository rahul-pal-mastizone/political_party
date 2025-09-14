<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();
$pdo = db();

if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare('DELETE FROM polls WHERE id = ?');
    $stmt->execute([(int)$_GET['id']]);
    header('Location: /admin/polls.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question'] ?? '');
    $opts = array_filter(array_map('trim', $_POST['options'] ?? []));
    if ($question && $opts) {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO polls (question, created_at) VALUES (?,?)');
        $stmt->execute([$question, db_now()]);
        $pollId = (int)$pdo->lastInsertId();
        $optStmt = $pdo->prepare('INSERT INTO poll_options (poll_id, label) VALUES (?,?)');
        foreach ($opts as $o) { $optStmt->execute([$pollId, $o]); }
        $pdo->commit();
    }
    header('Location: /admin/polls.php');
    exit;
}

$polls = $pdo->query('SELECT * FROM polls ORDER BY id DESC LIMIT 50')->fetchAll();
?><!doctype html>
<html lang="en"><head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Polls</title>
  <link rel="stylesheet" href="/styles/admin.css">
</head>
<body>
<header class="admin-header"><h1>Polls</h1><nav><a href="/admin/">Dashboard</a></nav></header>
<main class="admin-main">
  <form method="post" class="card">
    <h2>New Poll</h2>
    <label>Question<input name="question" required></label>
    <label>Options (add 2-5)
      <input name="options[]" placeholder="Option 1" required>
      <input name="options[]" placeholder="Option 2" required>
      <input name="options[]" placeholder="Option 3">
      <input name="options[]" placeholder="Option 4">
      <input name="options[]" placeholder="Option 5">
    </label>
    <button type="submit">Create</button>
  </form>

  <table style="margin-top:16px">
    <thead><tr><th>ID</th><th>Question</th><th>Options</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($polls as $p): ?>
        <tr>
          <td><?= (int)$p['id'] ?></td>
          <td><?= e($p['question']) ?></td>
          <td>
            <?php foreach ($pdo->query('SELECT * FROM poll_options WHERE poll_id='.(int)$p['id'].' ORDER BY id') as $o): ?>
              <div><?= e($o['label']) ?> (<?= (int)$o['votes'] ?>)</div>
            <?php endforeach; ?>
          </td>
          <td class="actions">
            <a href="/admin/polls.php?action=delete&id=<?= (int)$p['id'] ?>" onclick="return confirm('Delete poll?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body></html>

