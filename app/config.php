<?php
define('APP_NAME', 'My Site');

define('BASE_URL', '/project/public/');
define('ADMIN_BASE', '/project/admin/');

/* existing */
define('UPLOAD_DIR', __DIR__.'/../public/uploads/news');
define('UPLOAD_URL', BASE_URL.'uploads/news');

/* NEW: settings/media (site logo) */
define('UPLOAD_DIR_SETTINGS', __DIR__.'/../public/uploads/settings');
define('UPLOAD_URL_SETTINGS', BASE_URL.'uploads/settings');

define('DB_DSN', 'mysql:host=127.0.0.1;dbname=mysite;charset=utf8mb4');
define('DB_USER', 'root');
define('DB_PASS', '');
