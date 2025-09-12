<?php
function f($k,$d=''){ return e($item[$k] ?? $d); }
?>
<div class="mb-3">
  <label class="form-label">Label *</label>
  <input name="label" class="form-control" required value="<?= f('label') ?>">
</div>
<div class="mb-3">
  <label class="form-label">URL *</label>
  <input name="url" class="form-control" required value="<?= f('url', BASE_URL) ?>">
</div>
<div class="row">
  <div class="col-md-4 mb-3">
    <label class="form-label">Location</label>
    <select name="location" class="form-select">
      <?php $loc = f('location', $_GET['location'] ?? 'primary'); ?>
      <option value="primary" <?= $loc==='primary'?'selected':'' ?>>Primary</option>
      <option value="footer"  <?= $loc==='footer'?'selected':'' ?>>Footer</option>
    </select>
  </div>
  <div class="col-md-4 mb-3">
    <label class="form-label">Sort Order</label>
    <input type="number" name="sort_order" class="form-control" value="<?= f('sort_order',0) ?>">
  </div>
  <div class="col-md-4 mb-3">
    <label class="form-label">Active</label>
    <select name="active" class="form-select">
      <option value="1" <?= f('active',1)?'selected':'' ?>>Yes</option>
      <option value="0" <?= f('active',1)?'':'selected' ?>>No</option>
    </select>
  </div>
</div>
