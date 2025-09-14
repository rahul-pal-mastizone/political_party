<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';

session_boot();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (attempt_login($username, $password)) {
        header('Location: /admin/');
        exit;
    }
    $error = 'Invalid credentials';
}
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>
  <link rel="stylesheet" href="/styles/admin.css">
</head>
<body class="login">
  <form class="login-form" method="post">
    <h1>Admin Login</h1>
    <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
    <label>Username<input type="text" name="username" required></label>
    <label>Password<input type="password" name="password" required></label>
    <button type="submit">Login</button>
  </form>
</body>
</html>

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
