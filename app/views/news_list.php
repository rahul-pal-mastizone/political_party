<?php include __DIR__.'/partials/header.php'; ?>
<h1 class="mb-3">Latest News</h1>

<?php if (!$items): ?>
  <div class="alert alert-info">No news yet. Please check back soon.</div>
<?php endif; ?>

<div class="row g-3">
  <?php foreach ($items as $n): ?>
    <div class="col-md-6 col-lg-3">
      <div class="card h-100">
        <?php if($n['featured_image']): ?>
          <img class="card-img-top" src="<?= UPLOAD_URL.'/'.e($n['featured_image']) ?>" alt="">
        <?php endif; ?>
        <div class="card-body">
          <h5 class="card-title"><a href="<?= BASE_URL ?>?v=news-detail&slug=<?= e($n['slug']) ?>"><?= e($n['title']) ?></a></h5>
          <p class="card-text small text-muted"><?= e(date('M d, Y', strtotime($n['publish_at'] ?? $n['created_at']))) ?></p>
          <?php if($n['excerpt']): ?><p class="card-text"><?= e(mb_substr($n['excerpt'],0,120)) ?>…</p><?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php if ($pages > 1): ?>
<nav class="mt-4">
  <ul class="pagination">
    <?php for($i=1;$i<=$pages;$i++): ?>
      <li class="page-item <?= $i==$page?'active':'' ?>">
        <a class="page-link" href="<?= BASE_URL ?>?v=news&p=<?= $i ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>

<?php include __DIR__.'/partials/footer.php'; ?>
