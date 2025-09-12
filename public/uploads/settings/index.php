<?php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';
require_login();
check_csrf();

load_settings($pdo);

if ($_SERVER['REQUEST_METHOD']==='POST'){
  $site_title = trim($_POST['site_title'] ?? APP_NAME);
  $address    = trim($_POST['address'] ?? '');
  $email      = trim($_POST['email'] ?? '');
  $phone      = trim($_POST['phone'] ?? '');
  $facebook   = trim($_POST['facebook'] ?? '');
  $twitter    = trim($_POST['twitter'] ?? '');
  $instagram  = trim($_POST['instagram'] ?? '');
  $youtube    = trim($_POST['youtube'] ?? '');

  set_setting($pdo,'site_title',$site_title);
  set_setting($pdo,'address',$address);
  set_setting($pdo,'email',$email);
  set_setting($pdo,'phone',$phone);
  set_setting($pdo,'facebook',$facebook);
  set_setting($pdo,'twitter',$twitter);
  set_setting($pdo,'instagram',$instagram);
  set_setting($pdo,'youtube',$youtube);

  // logo upload
  if(!empty($_FILES['site_logo']['name'])){
    $f = $_FILES['site_logo'];
    if($f['error']===UPLOAD_ERR_OK){
      if(!is_dir(UPLOAD_DIR_SETTINGS)) mkdir(UPLOAD_DIR_SETTINGS,0775,true);
      $mime = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $f['tmp_name']);
      if(in_array($mime,['image/png','image/jpeg'])){
        $ext = $mime==='image/png' ? 'png' : 'jpg';
        $filename = 'logo-'.time().'.'.$ext;
        move_uploaded_file($f['tmp_name'], UPLOAD_DIR_SETTINGS.'/'.$filename);
        set_setting($pdo,'site_logo',$filename);
      } else {
        flash('err','Logo must be PNG or JPG.');
        redirect_admin('settings/index.php');
      }
    }
  }

  flash('ok','Settings saved.');
  redirect_admin('settings/index.php');
}

$seo=['title'=>'Settings'];
include __DIR__.'/../../app/views/partials/header.php';
?>
<h2>Settings</h2>
<form method="post" enctype="multipart/form-data" class="mt-3" style="max-width:840px">
  <?php csrf_field(); ?>

  <div class="mb-3">
    <label class="form-label">Site Title</label>
    <input name="site_title" class="form-control" value="<?= e(setting('site_title', APP_NAME)) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Logo (PNG/JPG)</label>
    <?php if(setting('site_logo')): ?>
      <div class="mb-2">
        <img src="<?= UPLOAD_URL_SETTINGS.'/'.e(setting('site_logo')) ?>" style="height:40px" alt="">
      </div>
    <?php endif; ?>
    <input type="file" name="site_logo" accept="image/*" class="form-control">
  </div>

  <div class="mb-3">
    <label class="form-label">Address</label>
    <textarea name="address" class="form-control" rows="2"><?= e(setting('address','')) ?></textarea>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Email</label>
      <input name="email" class="form-control" value="<?= e(setting('email','')) ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Phone</label>
      <input name="phone" class="form-control" value="<?= e(setting('phone','')) ?>">
    </div>
  </div>

  <fieldset class="border rounded p-3 mb-3">
    <legend class="float-none w-auto px-2 small">Social Links</legend>
    <div class="row g-3">
      <div class="col-md-6"><input class="form-control" name="facebook"  placeholder="Facebook URL"  value="<?= e(setting('facebook','')) ?>"></div>
      <div class="col-md-6"><input class="form-control" name="twitter"   placeholder="Twitter/X URL" value="<?= e(setting('twitter','')) ?>"></div>
      <div class="col-md-6"><input class="form-control" name="instagram" placeholder="Instagram URL" value="<?= e(setting('instagram','')) ?>"></div>
      <div class="col-md-6"><input class="form-control" name="youtube"   placeholder="YouTube URL"   value="<?= e(setting('youtube','')) ?>"></div>
    </div>
  </fieldset>

  <button class="btn btn-primary">Save</button>
</form>
<?php include __DIR__.'/../../app/views/partials/footer.php'; ?>
