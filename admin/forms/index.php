<?php
require_once __DIR__.'/../../app/config.php';
require_once __DIR__.'/../../app/db.php';
require_once __DIR__.'/../../app/helpers.php';
require_login();

$q = trim($_GET['q'] ?? '');
$where = "form_type='contact'";
$params = [];
if ($q !== '') { $where .= " AND (name LIKE :q OR email LIKE :q OR phone LIKE :q)"; $params[':q']="%$q%"; }

$cnt = $pdo->prepare("SELECT COUNT(*) c FROM form_submissions WHERE $where");
$cnt->execute($params);
$total = (int)$cnt->fetch()['c'];
list($page,$pages,$offset,$per) = paginate($total, 20);

$sql = "SELECT * FROM form_submissions WHERE $where ORDER BY id DESC LIMIT :o,:l";
$st = $pdo->prepare($sql);
foreach($params as $k=>$v){ $st->bindValue($k,$v); }
$st->bindValue(':o',$offset,PDO::PARAM_INT);
$st->bindValue(':l',$per,PDO::PARAM_INT);
$st->execute();
$rows = $st->fetchAll();

$seo=['title'=>'Contact Submissions'];
include __DIR__.'/../../app/views/partials/header.php';
?>
<div class="d-flex align-items-center mb-3">
  <h2 class="me-auto">Contact Submissions</h2>
  <a class="btn btn-outline-success" href="export.php">Export CSV</a>
</div>

<form class="mb-3" method="get">
  <div class="input-group">
    <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name/email/phone...">
    <button class="btn btn-outline-secondary">Search</button>
  </div>
</form>

<table class="table table-striped align-middle">
  <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Received</th><th></th></tr></thead>
  <tbody>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><?= e($r['name']) ?></td>
      <td><?= e($r['email']) ?></td>
      <td><?= e($r['phone']) ?></td>
      <td><?= e($r['created_at']) ?></td>
      <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="show.php?id=<?= (int)$r['id'] ?>">View</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php if ($pages > 1): ?>
<nav><ul class="pagination">
  <?php for($i=1;$i<=$pages;$i++): ?>
    <li class="page-item <?= $i==$page?'active':'' ?>">
      <a class="page-link" href="?q=<?= urlencode($q) ?>&p=<?= $i ?>"><?= $i ?></a>
    </li>
  <?php endfor; ?>
</ul></nav>
<?php endif; ?>

<?php include __DIR__.'/../../app/views/partials/footer.php'; ?>
