<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';
require_admin();
$user = current_user();
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="/styles/admin.css">
</head>
<body>
  <header class="admin-header">
    <h1>Admin Dashboard</h1>
    <nav><a href="/admin/posts.php">Posts</a> | <a href="/admin/links.php">Links</a> | <a href="/admin/polls.php">Polls</a> | <a href="/admin/logout.php">Logout</a></nav>
  </header>
  <main class="admin-main">
    <div class="card">
      <h2>Welcome, <?= e($user['username']) ?></h2>
      <p>Use the navigation above to manage content.</p>
    </div>
  </main>
</body>
</html>

<?php
require_once __DIR__.'/../app/config.php';
require_once __DIR__.'/../app/helpers.php';
require_login();
$seo=['title'=>'Admin'];
include __DIR__.'/../app/views/partials/header.php';
?>
<h1 class="mb-4">Admin Dashboard</h1>
<ul class="list-inline">
  <li class="list-inline-item"><a class="btn btn-outline-primary" href="news/index.php">Manage News</a></li>
  <li class="list-inline-item"><a class="btn btn-outline-secondary" href="<?= BASE_URL ?>">View Site</a></li>
  <li class="list-inline-item"><a class="btn btn-outline-danger" href="logout.php">Logout</a></li>
  <li class="list-inline-item"><a class="btn btn-outline-primary" href="menus/index.php">Menus</a></li>
  <li class="list-inline-item"><a class="btn btn-outline-primary" href="settings/index.php">Settings</a></li>
  <li class="list-inline-item"><a class="btn btn-outline-primary" href="forms/index.php">Contact Submissions</a></li>
</ul>
<?php include __DIR__.'/../app/views/partials/footer.php'; ?>
