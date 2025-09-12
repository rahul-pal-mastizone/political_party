<?php
$seo=['title'=> setting('site_title', APP_NAME)];
include __DIR__.'/partials/header.php';

/* Helpers to render ticker items (split by |) */
$ticker = setting('ticker_text','');
$ticker_items = array_filter(array_map('trim', explode('|', $ticker)));

/* Menus for CTAs & quick links */
$home_left  = get_menu($pdo,'home_left');   // stacked left cards (max 2)
$home_right = get_menu($pdo,'home_right');  // stacked right cards (max 2)
$quick_links= get_menu($pdo,'quick');       // quick links list

/* Latest news for "in short" */
$latest = [];
try {
  $q = $pdo->query("SELECT title,slug,publish_at,created_at FROM news
                    WHERE status='published' AND (publish_at IS NULL OR publish_at<=NOW())
                    ORDER BY COALESCE(publish_at,created_at) DESC LIMIT 8");
  $latest = $q->fetchAll();
} catch(Exception $e){ /* table may not exist yet */ }

/* Settings for images + side cards */
$banner      = setting('home_banner');
$ad_top      = setting('ad_strip_top');
$ad_mid      = setting('ad_strip_mid');
$ad_bot      = setting('ad_strip_bot');
$editorial_t = setting('editorial_title','Editorial');
$editorial_u = setting('editorial_url', BASE_URL.'?v=news');
$hrb_t       = setting('hrb_title','Hindu Rashtra Bharat');
$hrb_u       = setting('hrb_url', BASE_URL.'?v=news');
?>

<!-- Top ticker -->
<?php if($ticker_items): ?>
<div class="ticker mb-3">
  <div class="ticker__inner">
    <?php foreach($ticker_items as $it): ?>
      <span class="ticker__item">• <?= e($it) ?></span>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- Ad strip (top) -->
<?php if($ad_top): ?>
  <div class="ad-strip mb-3">
    <img src="<?= UPLOAD_URL_SETTINGS.'/'.e($ad_top) ?>" alt="" style="max-height:80px">
  </div>
<?php endif; ?>

<!-- Hero row (left CTAs + banner + right CTAs) -->
<div class="row g-3 align-items-stretch">
  <div class="col-lg-2">
    <?php foreach(array_slice($home_left,0,2) as $c): ?>
      <div class="cta"><a href="<?= e($c['url']) ?>"><?= e($c['label']) ?></a></div>
    <?php endforeach; ?>
  </div>

  <div class="col-lg-8">
    <div class="hero-banner">
      <?php if($banner): ?>
        <img src="<?= UPLOAD_URL_SETTINGS.'/'.e($banner) ?>" alt="">
      <?php else: ?>
        <div class="p-5 text-center text-muted">Upload a hero banner in Admin → Settings</div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-2">
    <?php foreach(array_slice($home_right,0,2) as $c): ?>
      <div class="cta"><a href="<?= e($c['url']) ?>"><?= e($c['label']) ?></a></div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Mid ticker -->
<?php if($ticker_items): ?>
<div class="ticker my-3">
  <div class="ticker__inner">
    <?php foreach($ticker_items as $it): ?>
      <span class="ticker__item">• <?= e($it) ?></span>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- Quick Links + Latest News + Editorial cards -->
<div class="row g-3">

  <div class="col-lg-3">
    <div class="section-band">Quick Links</div>
    <ul class="bullet-list">
      <?php foreach($quick_links as $q): ?>
        <li><a href="<?= e($q['url']) ?>"><?= e($q['label']) ?></a></li>
      <?php endforeach; ?>
      <?php if(!$quick_links): ?>
        <li class="text-muted">Add Quick Links in Admin → Menus (location: quick)</li>
      <?php endif; ?>
    </ul>

    <div class="section-band mt-4">Latest News in Short</div>
    <ul class="bullet-list">
      <?php foreach($latest as $n): ?>
        <li><a href="<?= BASE_URL ?>?v=news-detail&slug=<?= e($n['slug']) ?>"><?= e($n['title']) ?></a></li>
      <?php endforeach; ?>
      <?php if(!$latest): ?><li class="text-muted">No news yet.</li><?php endif; ?>
    </ul>
  </div>

  <div class="col-lg-6">
    <div class="section-band">Banner Image</div>
    <div class="hero-banner mb-3">
      <?php if($banner): ?>
        <img src="<?= UPLOAD_URL_SETTINGS.'/'.e($banner) ?>" alt="">
      <?php else: ?>
        <div class="p-5 text-center text-muted">Hero banner placeholder</div>
      <?php endif; ?>
    </div>
    <div class="text-muted small">Image Description (edit in Settings or make this dynamic later)</div>
  </div>

  <div class="col-lg-3">
    <div class="section-band"><?= e($editorial_t) ?></div>
    <div class="box p-3 mb-3" style="background:#243c2e;border:1px solid #355f47;border-radius:10px;">
      <a class="btn btn-light w-100" href="<?= e($editorial_u) ?>">Read</a>
    </div>

    <div class="section-band"><?= e($hrb_t) ?></div>
    <div class="box p-3" style="background:#3c2a24;border:1px solid #5a3f37;border-radius:10px;">
      <a class="btn btn-light w-100" href="<?= e($hrb_u) ?>">Read</a>
    </div>
  </div>
</div>

<!-- Ad strip (middle) -->
<?php if($ad_mid): ?>
  <div class="ad-strip my-3">
    <img src="<?= UPLOAD_URL_SETTINGS.'/'.e($ad_mid) ?>" alt="" style="max-height:80px">
  </div>
<?php endif; ?>

<?php
// Helper renderer for repeated 3-column sections
function section3($title){
  ?>
  <div class="section-band"><?= e($title) ?></div>
  <div class="row g-3 section-3col">
    <div class="col-lg-3">
      <div class="box">
        <div class="fw-bold mb-2">Text</div>
        <ul class="bullet-list">
          <li><a href="<?= BASE_URL ?>?v=news">Sample item 1</a></li>
          <li><a href="<?= BASE_URL ?>?v=news">Sample item 2</a></li>
          <li><a href="<?= BASE_URL ?>?v=news">Sample item 3</a></li>
        </ul>
        <a class="see-more" href="<?= BASE_URL ?>?v=news">See More →</a>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="box text-center">
        <div class="fw-bold mb-2">Image with</div>
        <img src="https://placehold.co/900x220/png" alt="">
        <div class="text-muted small mt-2">Image Description</div>
        <a class="see-more" href="<?= BASE_URL ?>?v=news">See More →</a>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="box">
        <div class="fw-bold mb-2">Video</div>
        <div style="aspect-ratio:16/9;background:#000;border-radius:8px;" class="mb-2"></div>
        <a class="see-more" href="<?= BASE_URL ?>?v=news">See More →</a>
      </div>
    </div>
  </div>
  <?php
}
?>

<?php
section3('Mudde');
section3('Highlight');
section3('Social Media');
section3('Movements');
section3('Janta Ka Rukh');
section3('Sangh Sandesh');
section3('Social Works');
section3('Yatraye');
section3('Cartoons Corner');
?>

<!-- Ad strip (bottom) -->
<?php if($ad_bot): ?>
  <div class="ad-strip my-4">
    <img src="<?= UPLOAD_URL_SETTINGS.'/'.e($ad_bot) ?>" alt="" style="max-height:80px">
  </div>
<?php endif; ?>

<?php include __DIR__.'/partials/footer.php'; ?>
