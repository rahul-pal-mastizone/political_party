<?php
// admin/settings/index.php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';

require_login();
check_csrf();

load_settings($pdo);

/**
 * Upload helper that stores a file under UPLOAD_DIR_SETTINGS
 * and saves the resulting filename into the settings table.
 */
function save_upload(PDO $pdo, string $input, string $keySave): void {
  if (empty($_FILES[$input]['name'])) return;

  if (!is_dir(UPLOAD_DIR_SETTINGS)) {
    mkdir(UPLOAD_DIR_SETTINGS, 0775, true);
  }

  if ($_FILES[$input]['error'] === UPLOAD_ERR_OK) {
    $fi = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($fi, $_FILES[$input]['tmp_name']);
    finfo_close($fi);

    if (!in_array($mime, ['image/png','image/jpeg'], true)) {
      flash('err', 'Images must be PNG/JPG');
      redirect_admin('settings/index.php');
    }

    $ext = $mime === 'image/png' ? 'png' : 'jpg';
    $filename = $keySave . '-' . time() . '.' . $ext;

    move_uploaded_file($_FILES[$input]['tmp_name'], UPLOAD_DIR_SETTINGS . '/' . $filename);
    set_setting($pdo, $keySave, $filename);
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // basic info
  set_setting($pdo,'site_title', trim($_POST['site_title'] ?? APP_NAME));
  set_setting($pdo,'address',    trim($_POST['address'] ?? ''));
  set_setting($pdo,'email',      trim($_POST['email'] ?? ''));
  set_setting($pdo,'phone',      trim($_POST['phone'] ?? ''));

  // socials
  foreach (['facebook','twitter','instagram','youtube'] as $k) {
    set_setting($pdo, $k, trim($_POST[$k] ?? ''));
  }

  // ticker (use | to separate multiple items)
  set_setting($pdo,'ticker_text', trim($_POST['ticker_text'] ?? ''));

  // editorial / hindu cards on the right column
  set_setting($pdo,'editorial_title', trim($_POST['editorial_title'] ?? 'Editorial'));
  set_setting($pdo,'editorial_url',   trim($_POST['editorial_url'] ?? BASE_URL.'?v=news'));
  set_setting($pdo,'hrb_title',       trim($_POST['hrb_title'] ?? 'Hindu Rashtra Bharat'));
  set_setting($pdo,'hrb_url',         trim($_POST['hrb_url'] ?? BASE_URL.'?v=news'));

  // uploads (pass $pdo!)
  save_upload($pdo, 'site_logo',   'site_logo');
  save_upload($pdo, 'home_banner', 'home_banner');
  save_upload($pdo, 'ad_strip_top','ad_strip_top');
  save_upload($pdo, 'ad_strip_mid','ad_strip_mid');
  save_upload($pdo, 'ad_strip_bot','ad_strip_bot');

  flash('ok','Settings saved.');
  redirect_admin('settings/index.php');
}

$seo=['title'=>'Settings'];
include __DIR__.'/../../app/views/partials/header.php';
?>
<h2>Settings</h2>

<?php if($m=flash('ok')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
<?php if($m=flash('err')): ?><div class="alert alert-danger"><?= e($m) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="mt-3" style="max-width:940px">
  <?php csrf_field(); ?>

  <div class="mb-3">
    <label class="form-label">Site Title</label>
    <input name="site_title" class="form-control" value="<?= e(setting('site_title', APP_NAME)) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Logo (PNG/JPG)</label>
    <?php if(setting('site_logo')): ?>
      <div class="mb-2"><img src="<?= UPLOAD_URL_SETTINGS.'/'.e(setting('site_logo')) ?>" style="height:44px" alt=""></div>
    <?php endif; ?>
    <input type="file" name="site_logo" accept="image/*" class="form-control">
  </div>

  <hr class="my-4">

  <div class="mb-3">
    <label class="form-label">Top Ticker Text (use | to separate items)</label>
    <input name="ticker_text" class="form-control" value="<?= e(setting('ticker_text','Breaking 1 | Breaking 2 | Breaking 3')) ?>">
  </div>

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Hero Banner (PNG/JPG)</label>
      <?php if(setting('home_banner')): ?>
        <div class="mb-2"><img src="<?= UPLOAD_URL_SETTINGS.'/'.e(setting('home_banner')) ?>" style="max-height:120px" alt=""></div>
      <?php endif; ?>
      <input type="file" name="home_banner" accept="image/*" class="form-control">
    </div>
    <div class="col-md-6">
      <label class="form-label">Ad Strip (Top)</label>
      <?php if(setting('ad_strip_top')): ?><div class="mb-2"><img src="<?= UPLOAD_URL_SETTINGS.'/'.e(setting('ad_strip_top')) ?>" style="max-height:80px"></div><?php endif; ?>
      <input type="file" name="ad_strip_top" accept="image/*" class="form-control">
      <label class="form-label mt-3">Ad Strip (Middle)</label>
      <?php if(setting('ad_strip_mid')): ?><div class="mb-2"><img src="<?= UPLOAD_URL_SETTINGS.'/'.e(setting('ad_strip_mid')) ?>" style="max-height:80px"></div><?php endif; ?>
      <input type="file" name="ad_strip_mid" accept="image/*" class="form-control">
      <label class="form-label mt-3">Ad Strip (Bottom)</label>
      <?php if(setting('ad_strip_bot')): ?><div class="mb-2"><img src="<?= UPLOAD_URL_SETTINGS.'/'.e(setting('ad_strip_bot')) ?>" style="max-height:80px"></div><?php endif; ?>
      <input type="file" name="ad_strip_bot" accept="image/*" class="form-control">
    </div>
  </div>

  <hr class="my-4">

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Editorial Card Title</label>
      <input name="editorial_title" class="form-control" value="<?= e(setting('editorial_title','Editorial')) ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Editorial Link URL</label>
      <input name="editorial_url" class="form-control" value="<?= e(setting('editorial_url', BASE_URL.'?v=news')) ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Hindu Rashtra Bharat Title</label>
      <input name="hrb_title" class="form-control" value="<?= e(setting('hrb_title','Hindu Rashtra Bharat')) ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Hindu Rashtra Bharat URL</label>
      <input name="hrb_url" class="form-control" value="<?= e(setting('hrb_url', BASE_URL.'?v=news')) ?>">
    </div>
  </div>

  <hr class="my-4">

  <div class="mb-3">
    <label class="form-label">Address</label>
    <textarea name="address" class="form-control" rows="2"><?= e(setting('address','')) ?></textarea>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3"><label class="form-label">Email</label><input name="email" class="form-control" value="<?= e(setting('email','')) ?>"></div>
    <div class="col-md-6 mb-3"><label class="form-label">Phone</label><input name="phone" class="form-control" value="<?= e(setting('phone','')) ?>"></div>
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
