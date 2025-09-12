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
