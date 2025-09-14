<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';

$pdo = db();

function fetch_section_posts(PDO $pdo, string $sectionKey, int $limit = 6): array {
    $stmt = $pdo->prepare('SELECT * FROM posts WHERE is_published = 1 AND section_key = ? ORDER BY published_at DESC NULLS LAST, id DESC LIMIT ?');
    $stmt->bindValue(1, $sectionKey, PDO::PARAM_STR);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

$topScroller = fetch_section_posts($pdo, 'top_scroller', 10);
$bannerMain = fetch_section_posts($pdo, 'banner_main', 1);
$leftBoxes  = fetch_section_posts($pdo, 'left_boxes', 3);
$rightBoxes = fetch_section_posts($pdo, 'right_boxes', 3);
$quickLinks = $pdo->query("SELECT * FROM links WHERE area='quick_links' ORDER BY position ASC")->fetchAll();
$poll       = $pdo->query('SELECT * FROM polls ORDER BY id DESC LIMIT 1')->fetch();
$pollOptions = [];
if ($poll) {
    $stmt = $pdo->prepare('SELECT * FROM poll_options WHERE poll_id = ? ORDER BY id');
    $stmt->execute([$poll['id']]);
    $pollOptions = $stmt->fetchAll();
}

?><!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ABSS News</title>
    <link rel="stylesheet" href="/styles/site.css">
  </head>
  <body>
    <header class="site-header">
      <div class="logo">ABSS</div>
      <div class="title">अखिल भारतीय शासक संघ</div>
    </header>

    <div class="ticker">
      <marquee>
        <?php foreach ($topScroller as $p): ?>
          <span><?= e($p['title']) ?></span>
        <?php endforeach; ?>
      </marquee>
    </div>

    <nav class="main-nav">
      <a href="#">Home</a>
      <a href="#">उद्देश्य</a>
      <a href="#">मिशन</a>
      <a href="#">विजन</a>
      <a href="#">हम क्यों</a>
      <a href="#">हमारे बारे में</a>
      <a href="#">गैलरी</a>
      <a href="#">मूवमेंट्स</a>
      <a href="#">सम्पादकीय</a>
      <a href="#">कर्त्तव्यपथ</a>
    </nav>

    <main class="layout">
      <aside class="left-col">
        <?php foreach ($leftBoxes as $i => $p): ?>
          <div class="card box">
            <h3><?= e($p['title']) ?></h3>
            <p><?= e($p['excerpt'] ?? '') ?></p>
          </div>
        <?php endforeach; ?>
        <div class="quick-links">
          <h3>Quick Links</h3>
          <ul>
            <?php foreach ($quickLinks as $l): ?>
              <li><a href="<?= e($l['url']) ?>" target="_blank" rel="noopener"><?= e($l['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </aside>

      <section class="center-col">
        <?php if (!empty($bannerMain)): $b = $bannerMain[0]; ?>
          <article class="hero">
            <?php if ($b['image']): ?><img src="/uploads/<?= e($b['image']) ?>" alt=""><?= endif; ?>
            <h2><?= e($b['title']) ?></h2>
            <p><?= e($b['excerpt'] ?? '') ?></p>
          </article>
        <?php endif; ?>

        <section class="strip-ad" aria-label="Strip advertisement"></section>

        <?php
          $triples = [
            ['mudde','Mudde'],
            ['highlight','Highlight'],
            ['social_media','Social Media'],
            ['movements','Movements'],
            ['janta_ka_rukh','Janta Ka Rukh'],
            ['sangh_sandesh','Sangh Sandesh'],
            ['social_works','Social Works'],
            ['yatraye','Yatraye'],
            ['cartoons','Cartoons Corner'],
          ];
          foreach ($triples as [$key,$title]):
            $items = fetch_section_posts($pdo, $key, 9);
        ?>
          <section class="triple" id="sec-<?= e($key) ?>">
            <h2><?= e($title) ?></h2>
            <div class="triple-grid">
              <div class="triple-col text">
                <?php foreach (array_slice($items,0,3) as $p): ?>
                  <a class="list-item" href="#"><?= e($p['title']) ?></a>
                <?php endforeach; ?>
                <a class="see-more" href="#">See More</a>
              </div>
              <div class="triple-col image">
                <?php $img = $items[3] ?? null; if ($img): ?>
                  <?php if ($img['image']): ?><img src="/uploads/<?= e($img['image']) ?>" alt=""><?php endif; ?>
                  <h3><?= e($img['title']) ?></h3>
                <?php endif; ?>
                <a class="see-more" href="#">See More</a>
              </div>
              <div class="triple-col video">
                <?php foreach (array_slice($items,4,3) as $p): ?>
                  <a class="list-item" href="#"><?= e($p['title']) ?></a>
                <?php endforeach; ?>
                <a class="see-more" href="#">See More</a>
              </div>
            </div>
          </section>
          <section class="strip-ad" aria-label="Strip advertisement"></section>
        <?php endforeach; ?>
      </section>

      <aside class="right-col">
        <?php if ($poll): ?>
          <div class="poll">
            <h3>Polls</h3>
            <form method="post" action="/poll_vote.php">
              <p class="question"><?= e($poll['question']) ?></p>
              <?php foreach ($pollOptions as $opt): ?>
                <label class="option"><input type="radio" name="option_id" value="<?= (int)$opt['id'] ?>"> <?= e($opt['label']) ?></label>
              <?php endforeach; ?>
              <input type="hidden" name="poll_id" value="<?= (int)$poll['id'] ?>">
              <button type="submit">Vote</button>
            </form>
            <a class="see-more" href="#">See More Polls</a>
          </div>
        <?php endif; ?>
        <?php foreach ($rightBoxes as $p): ?>
          <div class="card box">
            <h3><?= e($p['title']) ?></h3>
            <p><?= e($p['excerpt'] ?? '') ?></p>
          </div>
        <?php endforeach; ?>
      </aside>
    </main>

    <footer class="site-footer">
      <div class="footer-section">
        Akhil Bhartiya Shasak Sangh<br>
        Jaguvas Road, Behror, Raj.
      </div>
      <div class="footer-section">
        <strong>Important Links</strong>
        <ul>
          <?php foreach ($pdo->query("SELECT * FROM links WHERE area='footer' ORDER BY position ASC") as $l): ?>
            <li><a href="<?= e($l['url']) ?>" target="_blank" rel="noopener"><?= e($l['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="footer-section">
        <strong>Social Presence</strong>
        <ul class="social">
          <?php foreach ($pdo->query("SELECT * FROM links WHERE area='social' ORDER BY position ASC") as $l): ?>
            <li><a href="<?= e($l['url']) ?>" target="_blank" rel="noopener"><?= e($l['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </footer>
  </body>
  </html>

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
