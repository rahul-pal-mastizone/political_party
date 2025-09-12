<?php
// Start session once for CSRF/flash/auth
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/* -------------------------------------------------------
|  Basic utils
| ------------------------------------------------------*/
function e($str) {
  return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/* -------------------------------------------------------
|  CSRF
| ------------------------------------------------------*/
function csrf_token() {
  if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
  }
  return $_SESSION['csrf'];
}
function csrf_field() {
  echo '<input type="hidden" name="csrf" value="'.csrf_token().'">';
}
function check_csrf() {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = isset($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf']);
    if (!$ok) {
      http_response_code(419);
      exit('CSRF token mismatch');
    }
  }
}

/* -------------------------------------------------------
|  Redirects (Public vs Admin)
|  NOTE: config.php must define BASE_URL and ADMIN_BASE.
| ------------------------------------------------------*/
if (!defined('BASE_URL'))  define('BASE_URL', '/');       // safe fallback
if (!defined('ADMIN_BASE')) define('ADMIN_BASE', '/admin/'); // safe fallback

function redirect(string $path) : void {
  // Absolute URL or begins with "/" -> send as-is
  if (preg_match('#^https?://#i', $path) || str_starts_with($path, '/')) {
    header("Location: $path"); exit;
  }
  header('Location: ' . rtrim(BASE_URL, '/') . '/' . ltrim($path, '/'));
  exit;
}

function redirect_admin(string $path) : void {
  if (preg_match('#^https?://#i', $path) || str_starts_with($path, '/')) {
    header("Location: $path"); exit;
  }
  header('Location: ' . rtrim(ADMIN_BASE, '/') . '/' . ltrim($path, '/'));
  exit;
}

/* -------------------------------------------------------
|  Slug
| ------------------------------------------------------*/
function slugify(string $text): string {
  // replace non letter or digits by -
  $text = preg_replace('~[^\pL\d]+~u', '-', $text);

  // transliterate (if iconv available)
  if (function_exists('iconv')) {
    $t = @iconv('UTF-8', 'ASCII//TRANSLIT', $text);
    if ($t !== false) $text = $t;
  }

  // remove unwanted characters
  $text = preg_replace('~[^-\w]+~', '', $text);
  $text = trim($text, '-');
  $text = preg_replace('~-+~', '-', $text);
  $text = strtolower($text);

  return $text !== '' ? $text : bin2hex(random_bytes(4));
}

/* -------------------------------------------------------
|  Flash messages
| ------------------------------------------------------*/
function flash(string $key, ?string $msg = null) {
  if ($msg === null) {
    $m = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $m;
  }
  $_SESSION['flash'][$key] = $msg;
}

/* -------------------------------------------------------
|  Pagination helper
| ------------------------------------------------------*/
function paginate(int $total, int $perPage = 10): array {
  $page   = max(1, (int)($_GET['p'] ?? 1));
  $pages  = max(1, (int)ceil($total / $perPage));
  $offset = ($page - 1) * $perPage;
  return [$page, $pages, $offset, $perPage];
}

/* -------------------------------------------------------
|  Auth helpers
| ------------------------------------------------------*/
function is_logged_in(): bool {
  return !empty($_SESSION['user']);
}

function require_login(): void {
  if (!is_logged_in()) {
    redirect_admin('login.php'); // IMPORTANT: keep admin base
  }
}

/* -------------------------------------------------------
|  Settings (key/value) cache + Menu helpers
|  Requires a valid PDO instance.
| ------------------------------------------------------*/
function load_settings(PDO $pdo): void {
  if (!empty($GLOBALS['__settings_loaded'])) return;
  $GLOBALS['__settings'] = [];
  $st = $pdo->query("SELECT `key`,`value` FROM settings");
  foreach ($st as $r) {
    $GLOBALS['__settings'][$r['key']] = $r['value'];
  }
  $GLOBALS['__settings_loaded'] = true;
}

function setting(string $key, $default = null) {
  return $GLOBALS['__settings'][$key] ?? $default;
}

function set_setting(PDO $pdo, string $key, $value): void {
  $st = $pdo->prepare(
    "INSERT INTO settings (`key`,`value`) VALUES (?, ?)
     ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)"
  );
  $st->execute([$key, $value]);
  $GLOBALS['__settings'][$key] = $value;
}

function get_menu(PDO $pdo, string $location = 'primary'): array {
  $st = $pdo->prepare(
    "SELECT * FROM menu_items
     WHERE location = ? AND active = 1
     ORDER BY sort_order ASC, id ASC"
  );
  $st->execute([$location]);
  return $st->fetchAll(PDO::FETCH_ASSOC);
}
