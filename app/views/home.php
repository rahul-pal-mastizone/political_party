<?php
$seo = $seo ?? ['title' => 'Home'];
include __DIR__ . '/partials/header.php';
?>
<h1>Welcome</h1>
<p>This is your PHP-only site. Go to <a href="<?= BASE_URL ?>?v=news">News</a>.</p>
<?php include __DIR__ . '/partials/footer.php'; ?>
