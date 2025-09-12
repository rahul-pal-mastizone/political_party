<?php
require_once __DIR__.'/../app/config.php';
require_once __DIR__.'/../app/db.php';
require_once __DIR__.'/../app/helpers.php';
check_csrf();

if ($_SERVER['REQUEST_METHOD']==='POST'){
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';

  $st = $pdo->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
  $st->execute([$email]);
  $user = $st->fetch();

  if ($user && password_verify($pass, $user['password'])){
    $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'role'=>$user['role']];
    redirect_admin('index.php');          // stay under /admin/
  } else {
    flash('err','Invalid credentials');
    redirect_admin('login.php');          // stay under /admin/
  }
}

$seo=['title'=>'Admin Login'];
include __DIR__.'/../app/views/partials/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <?php if($m=flash('err')): ?><div class="alert alert-danger"><?= e($m) ?></div><?php endif; ?>
    <h3 class="mb-3">Admin Login</h3>
    <form method="post">
      <?php csrf_field(); ?>
      <div class="mb-2">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
  </div>
</div>
<?php include __DIR__.'/../app/views/partials/footer.php'; ?>
