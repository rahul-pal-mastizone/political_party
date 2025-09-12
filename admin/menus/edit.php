<?php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';
require_login(); check_csrf();

$id=(int)($_GET['id'] ?? 0);
$st=$pdo->prepare("SELECT * FROM menu_items WHERE id=?"); $st->execute([$id]); $item=$st->fetch();
if(!$item){ http_response_code(404); exit('Not found'); }

$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $label=trim($_POST['label'] ?? '');
  $url  =trim($_POST['url'] ?? '');
  $loc  =$_POST['location'] ?? 'primary';
  $sort =(int)($_POST['sort_order'] ?? 0);
  $act  =(int)($_POST['active'] ?? 1);

  if($label==='') $errors['label']='Required';
  if($url==='')   $errors['url']='Required';

  if(!$errors){
    $st=$pdo->prepare("UPDATE menu_items SET label=?, url=?, location=?, sort_order=?, active=? WHERE id=?");
    $st->execute([$label,$url,$loc,$sort,$act,$id]);
    flash('ok','Menu item updated');
    redirect_admin('menus/index.php?location='.$loc);
  }
  $item = compact('label','url','location','sort_order','active');
}

$seo=['title'=>'Edit Menu Item'];
include __DIR__.'/../../app/views/partials/header.php';
?>
<h2>Edit Menu Item</h2>
<form method="post">
  <?php csrf_field(); ?>
  <?php include __DIR__.'/_form.php'; ?>
  <button class="btn btn-primary">Update</button>
  <a class="btn btn-secondary" href="index.php?location=<?= e($item['location']) ?>">Back</a>
</form>
<?php include __DIR__.'/../../app/views/partials/footer.php'; ?>
