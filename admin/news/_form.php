<?php
// expects $item (array or default) and $errors (array)
function f($key,$default=''){ return e($item[$key] ?? $default); }
?>
<div class="mb-3">
  <label class="form-label">Title *</label>
  <input name="title" class="form-control" required value="<?= f('title') ?>">
  <?php if(!empty($errors['title'])): ?><div class="text-danger small"><?= e($errors['title']) ?></div><?php endif; ?>
</div>
<div class="mb-3">
  <label class="form-label">Slug (auto if blank)</label>
  <input name="slug" class="form-control" value="<?= f('slug') ?>">
</div>
<div class="mb-3">
  <label class="form-label">Excerpt</label>
  <textarea name="excerpt" class="form-control" rows="3"><?= f('excerpt') ?></textarea>
</div>
<div class="mb-3">
  <label class="form-label">Body (basic HTML allowed)</label>
  <textarea name="body" class="form-control" rows="8" required><?= f('body') ?></textarea>
</div>
<div class="mb-3">
  <label class="form-label">Featured Image (JPG/PNG ≤ 2MB)</label>
  <?php if(!empty($item['featured_image'])): ?>
    <div class="mb-2"><img src="<?= UPLOAD_URL.'/'.e($item['featured_image']) ?>" style="max-height:120px" alt=""></div>
  <?php endif; ?>
  <input type="file" name="image" accept="image/*" class="form-control">
</div>
<div class="row">
  <div class="col-md-4 mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
      <option value="draft" <?= f('status')==='draft'?'selected':'' ?>>Draft</option>
      <option value="published" <?= f('status')==='published'?'selected':'' ?>>Published</option>
    </select>
  </div>
  <div class="col-md-4 mb-3">
    <label class="form-label">Publish At (optional)</label>
    <input type="datetime-local" name="publish_at" class="form-control"
      value="<?= isset($item['publish_at']) && $item['publish_at'] ? date('Y-m-d\TH:i', strtotime($item['publish_at'])) : '' ?>">
  </div>
</div>
<fieldset class="border rounded p-3 mb-3">
  <legend class="float-none w-auto px-2 small">SEO</legend>
  <div class="mb-2">
    <label class="form-label">SEO Title</label>
    <input name="seo_title" class="form-control" value="<?= f('seo_title') ?>">
  </div>
  <div>
    <label class="form-label">SEO Description</label>
    <textarea name="seo_description" class="form-control" rows="2"><?= f('seo_description') ?></textarea>
  </div>
</fieldset>
