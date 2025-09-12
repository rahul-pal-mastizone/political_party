<?php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT * FROM form_submissions WHERE id=? LIMIT 1");
$st->execute([$id]);
$item = $st->fetch();
if(!$item){ http_response_code(404); exit('Not found'); }

$seo=['title'=>'View Submission #'.$id];
include __DIR__.'/../../app/views/partials/header.php';
?>
<h2>Submission #<?= (int)$item['id'] ?></h2>
<table class="table">
  <tr><th style="width:160px">Name</th><td><?= e($item['name']) ?></td></tr>
  <tr><th>Email</th><td><?= e($item['email']) ?></td></tr>
  <tr><th>Phone</th><td><?= e($item['phone']) ?></td></tr>
  <tr><th>Received</th><td><?= e($item['created_at']) ?></td></tr>
  <tr><th>Message</th><td><pre class="mb-0"><?= e($item['message']) ?></pre></td></tr>
</table>
<a class="btn btn-secondary" href="index.php">Back</a>
<?php include __DIR__.'/../../app/views/partials/footer.php'; ?>
