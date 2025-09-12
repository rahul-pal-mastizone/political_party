<?php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';
require_login();

$loc = $_GET['location'] ?? 'primary';
$st = $pdo->prepare("SELECT * FROM menu_items WHERE location=? ORDER BY sort_order ASC, id ASC");
$st->execute([$loc]);
$rows = $st->fetchAll();

$seo=['title'=>'Menus'];
include __DIR__.'/../../app/views/partials/header.php';
?>
<div class="d-flex align-items-center mb-3">
  <h2 class="me-auto">Menus (<?= e($loc) ?>)</h2>
  <a class="btn btn-primary" href="create.php?location=<?= urlencode($loc) ?>">+ Create</a>
</div>

<div class="mb-3 d-flex gap-2 flex-wrap">
  <?php foreach (['primary','footer','home_left','home_right','quick'] as $k): ?>
    <a class="btn btn-sm btn-outline-secondary <?= $loc===$k?'active':'' ?>" href="?location=<?= $k ?>"><?= ucfirst(str_replace('_',' ', $k)) ?></a>
  <?php endforeach; ?>
</div>

<table class="table table-striped align-middle">
  <thead><tr><th>#</th><th>Label</th><th>URL</th><th>Order</th><th>Active</th><th></th></tr></thead>
  <tbody>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td><?= e($r['label']) ?></td>
        <td><code><?= e($r['url']) ?></code></td>
        <td><?= (int)$r['sort_order'] ?></td>
        <td><?= $r['active']?'Yes':'No' ?></td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= (int)$r['id'] ?>">Edit</a>
          <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Delete this menu item?')">
            <?php csrf_field(); ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<p class="text-muted small">
  Tips: Internal URLs can be like <code><?= e(BASE_URL) ?></code>, <code><?= e(BASE_URL) ?>?v=news</code>, or <code><?= e(BASE_URL) ?>?v=contact</code>.
</p>
<?php include __DIR__.'/../../app/views/partials/footer.php'; ?>
