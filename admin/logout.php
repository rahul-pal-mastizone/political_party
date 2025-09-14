<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/auth.php';
logout();
header('Location: /admin/login.php');
exit;

<?php
require_once __DIR__.'/../app/config.php';   // <-- add this
require_once __DIR__.'/../app/helpers.php';  // keep this
session_destroy();
redirect_admin('login.php');
