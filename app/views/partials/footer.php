</main>
<footer class="border-top py-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
      <div>&copy; <?= date('Y') ?> <?= e(setting('site_title', APP_NAME)) ?></div>
      <div class="d-flex gap-3">
        <?php if (!empty($menu_footer)): ?>
          <?php foreach($menu_footer as $m): ?>
            <a href="<?= e($m['url']) ?>" class="text-decoration-none"><?= e($m['label']) ?></a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
