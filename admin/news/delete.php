<?php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';
require_login();
check_csrf();

if($_SERVER['REQUEST_METHOD']!=='POST') redirect('admin/news/index.php');
$id = (int)($_POST['id'] ?? 0);
$st = $pdo->prepare("DELETE FROM news WHERE id=?");
$st->execute([$id]);
// after successful insert:
flash('ok','News created');
redirect_admin('news/index.php');
