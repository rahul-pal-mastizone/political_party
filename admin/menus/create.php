<?php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';
require_login(); check_csrf();

$item=['location'=>($_GET['location'] ?? 'primary'),'active'=>1,'sort_order'=>0]; $errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $label = trim($_POST['label'] ?? '');
  $url   = trim($_POST['url'] ?? '');
  $loc   = $_POST['location'] ?? 'primary';
  $sort  = (int)($_POST['sort_order'] ?? 0);
  $act   = (int)($_POST['active'] ?? 1);

  if($label==='') $errors['label']='Required';
  if($url==='')   $errors['url']='Required';

  if(!$errors){
    $st=$pdo->prepare("INSERT INTO menu_items (label,url,location,sort_order,active) VALUES (?,?,?,?,?)");
    $st->execute([$label,$url,$loc,$sort,$act]);
    flash('ok','Menu item created');
    redirect_admin('menus/index.php?location='.$loc);
  }
  $item = compact('label','url') + ['location'=>$loc,'sort_order'=>$sort,'active'=>$act];
}

$seo=['title'=>'Create Menu Item'];
include __DIR__.'/../../app/views/partials/header.php';
?>
<h2>Create Menu Item</h2>
<form method="post">
  <?php csrf_field(); ?>
  <?php include __DIR__.'/_form.php'; ?>
  <button class="btn btn-primary">Save</button>
  <a class="btn btn-secondary" href="index.php?location=<?= e($item['location']) ?>">Cancel</a>
</form>
<?php include __DIR__.'/../../app/views/partials/footer.php'; ?>
