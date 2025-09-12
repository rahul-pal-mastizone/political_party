<?php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';
require_login();
check_csrf();

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT * FROM news WHERE id=?");
$st->execute([$id]);
$item = $st->fetch();
if(!$item){ http_response_code(404); exit('Not found'); }

$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $title = trim($_POST['title'] ?? '');
  $slug  = trim($_POST['slug'] ?? '');
  $excerpt = trim($_POST['excerpt'] ?? '');
  $body  = trim($_POST['body'] ?? '');
  $status = $_POST['status'] ?? 'draft';
  $publish_at = $_POST['publish_at'] ? date('Y-m-d H:i:s', strtotime($_POST['publish_at'])) : null;
  $seo_title = trim($_POST['seo_title'] ?? '');
  $seo_description = trim($_POST['seo_description'] ?? '');

  if($title===''){ $errors['title']='Title is required'; }
  if($slug===''){ $slug = slugify($title); }

  // unique slug (except current)
  $stx = $pdo->prepare("SELECT COUNT(*) c FROM news WHERE slug=? AND id<>?");
  $stx->execute([$slug,$id]);
  if($stx->fetch()['c']>0){ $slug .= '-'.substr(bin2hex(random_bytes(2)),0,4); }

  $filename = $item['featured_image'];
  if(!empty($_FILES['image']['name'])){
    $f = $_FILES['image'];
    if($f['error']===UPLOAD_ERR_OK){
      if($f['size']>2*1024*1024){ $errors['image']='Image too large'; }
      $mime = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $f['tmp_name']);
      if(!in_array($mime,['image/jpeg','image/png'])){ $errors['image']='Invalid image type'; }
      if(empty($errors)){
        if(!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR,0775,true);
        $ext = $mime==='image/png' ? 'png':'jpg';
        $filename = $slug.'-'.time().'.'.$ext;
        move_uploaded_file($f['tmp_name'], UPLOAD_DIR.'/'.$filename);
      }
    }
  }

  if(!$errors){
    $stmt = $pdo->prepare("UPDATE news SET title=?, slug=?, excerpt=?, body=?, featured_image=?, status=?, publish_at=?, seo_title=?, seo_description=? WHERE id=?");
    $stmt->execute([$title,$slug,$excerpt,$body,$filename,$status,$publish_at,$seo_title,$seo_description,$id]);
      // after successful insert:
      flash('ok','News created');
      redirect_admin('news/index.php');
  }
  $item = array_merge($item, compact('title','slug','excerpt','body','status','publish_at','seo_title','seo_description','featured_image'));
}

$seo=['title'=>'Edit News'];
include __DIR__.'/../../app/views/partials/header.php';
?>
<h2 class="mb-3">Edit News</h2>
<form method="post" enctype="multipart/form-data">
  <?php csrf_field(); ?>
  <?php include __DIR__.'/_form.php'; ?>
  <button class="btn btn-primary">Update</button>
  <a class="btn btn-secondary" href="index.php">Back</a>
</form>
<?php include __DIR__.'/../../app/views/partials/footer.php'; ?>
