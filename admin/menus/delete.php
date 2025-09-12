<?php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';
require_login(); check_csrf();

if($_SERVER['REQUEST_METHOD']!=='POST') redirect_admin('menus/index.php');
$id=(int)($_POST['id'] ?? 0);
$st=$pdo->prepare("DELETE FROM menu_items WHERE id=?"); $st->execute([$id]);
flash('ok','Menu item deleted');
redirect_admin('menus/index.php');
