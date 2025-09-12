<?php
define('ROOT', dirname(__DIR__));
require_once ROOT . '/app/config.php';
require_once ROOT . '/app/db.php';
require_once ROOT . '/app/helpers.php';

/* NEW: load settings + menus for header/footer */
load_settings($pdo);
$menu_primary = get_menu($pdo,'primary');
$menu_footer  = get_menu($pdo,'footer');

$view = $_GET['v'] ?? 'home';

if ($view === 'news') {
    require ROOT . '/app/controllers/news_list.php';
} elseif ($view === 'news-detail') {
    require ROOT . '/app/controllers/news_detail.php';
} elseif ($view === 'contact') {
    require ROOT . '/app/controllers/contact.php';
} else {
    require ROOT . '/app/views/home.php';
}
