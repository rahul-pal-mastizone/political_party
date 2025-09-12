<?php
$t   = $seo['title'] ?? APP_NAME;
$d   = $seo['description'] ?? '';
$og  = $seo['image'] ?? '';
$brand = setting('site_title', APP_NAME);
$logoFile = setting('site_logo');  // stored as filename
$logoUrl  = $logoFile ? (UPLOAD_URL_SETTINGS.'/'.$logoFile) : null;
?>
<!doctype html>
<html lang="hi">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($t) ?></title>
<meta name="description" content="<?= e($d) ?>">
<?php if($og): ?><meta property="og:image" content="<?= e($og) ?>"><?php endif; ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/site.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-light border-bottom">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>">
      <?php if($logoUrl): ?>
        <img src="<?= e($logoUrl) ?>" alt="<?= e($brand) ?>" style="height:28px">
      <?php endif; ?>
      <span><?= e($brand) ?></span>
    </a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">☰</button>
    <div id="nav" class="collapse navbar-collapse">
      <div class="navbar-nav ms-auto">
        <?php if (!empty($menu_primary)): ?>
          <?php foreach($menu_primary as $m): ?>
            <a class="nav-link" href="<?= e($m['url']) ?>"><?= e($m['label']) ?></a>
          <?php endforeach; ?>
        <?php else: ?>
          <a class="nav-link" href="<?= BASE_URL ?>?v=news">News</a>
          <a class="nav-link" href="<?= BASE_URL ?>?v=contact">Contact</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php if($m = flash('ok')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
<?php if($m = flash('err')): ?><div class="alert alert-danger"><?= e($m) ?></div><?php endif; ?>
