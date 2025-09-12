<?php include __DIR__.'/partials/header.php'; ?>
<article class="mx-auto" style="max-width: 900px">
  <h1><?= e($news['title']) ?></h1>
  <p class="text-muted small mb-3">
    <?= e(date('M d, Y', strtotime($news['publish_at'] ?? $news['created_at']))) ?>
    <?php if($news['author_name']): ?> • By <?= e($news['author_name']) ?><?php endif; ?>
  </p>
  <?php if($news['featured_image']): ?>
    <img class="img-fluid mb-3 rounded" src="<?= UPLOAD_URL.'/'.e($news['featured_image']) ?>" alt="">
  <?php endif; ?>
  <div><?= $news['body'] /* body is trusted from admin with basic HTML; keep WYSIWYG clean */ ?></div>
</article>
<?php include __DIR__.'/partials/footer.php'; ?>
