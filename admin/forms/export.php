<?php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';
require_login();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=contact_submissions.csv');

$out = fopen('php://output', 'w');
fputcsv($out, ['id','name','email','phone','message','created_at']);

$st = $pdo->query("SELECT id,name,email,phone,message,created_at FROM form_submissions WHERE form_type='contact' ORDER BY id DESC");
while($r = $st->fetch()){
  fputcsv($out, [$r['id'],$r['name'],$r['email'],$r['phone'],$r['message'],$r['created_at']]);
}
fclose($out);
exit;
