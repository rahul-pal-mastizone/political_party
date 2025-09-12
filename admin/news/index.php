<?php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';
require_login();

$search = trim($_GET['q'] ?? '');
$where = '1=1';
$params = [];
if ($search !== '') { $where .= ' AND title LIKE :q'; $params[':q'] = "%$search%"; }

$cnt = $pdo->prepare("SELECT COUNT(*) c FROM news WHERE $where");
$cnt->execute($params);
$total = (int)$cnt->fetch()['c'];
list($page,$pages,$offset,$perPage) = paginate($total, 12);

$sql = "SELECT id,title,slug,status,publish_at,created_at FROM news WHERE $where
        ORDER BY updated_at DESC LIMIT :o,:l";
$st = $pdo->prepare($sql);
foreach($params as $k=>$v){ $st->bindValue($k,$v); }
$st->bindValue(':o',$offset,PDO::PARAM_INT);
$st->bindValue(':l',$perPage,PDO::PARAM_INT);
$st->execute();
$rows = $st->fetchAll();

$seo=['title'=>'News'];
include __DIR__.'/../../app/views/partials/header.php';
?>
<div class="d-flex align-items-center mb-3">
  <h2 class="me-auto">News</h2>
  <a class="btn btn-primary" href="create.php">+ Create</a>
</div>

<form class="mb-3" method="get">
  <div class="input-group">
    <input class="form-control" type="search" name="q" value="<?= e($search) ?>" placeholder="Search title...">
    <button class="btn btn-outline-secondary">Search</button>
  </div>
</form>

<table class="table table-striped align-middle">
  <thead><tr><th>Title</th><th>Status</th><th>Publish</th><th></th></tr></thead>
  <tbody>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><strong><?= e($r['title']) ?></strong><br><small class="text-muted"><?= e($r['slug']) ?></small></td>
        <td><span class="badge bg-<?= $r['status']==='published'?'success':'secondary' ?>"><?= e($r['status']) ?></span></td>
        <td><?= e($r['publish_at'] ?: $r['created_at']) ?></td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
          <form action="delete.php" method="post" class="d-inline" onsubmit="return confirm('Delete this?')">
            <?php csrf_field(); ?>
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<nav>
  <ul class="pagination">
    <?php for($i=1;$i<=$pages;$i++): ?>
      <li class="page-item <?= $i==$page?'active':'' ?>">
        <a class="page-link" href="?q=<?= urlencode($search) ?>&p=<?= $i ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php include __DIR__.'/../../app/views/partials/footer.php'; ?>
