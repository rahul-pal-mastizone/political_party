<?php include __DIR__.'/partials/header.php'; ?>
<h1>Contact</h1>

<?php if($m = flash('ok')): ?>
  <div class="alert alert-success"><?= e($m) ?></div>
<?php endif; ?>

<form method="post" class="mt-3" style="max-width:640px">
  <?php csrf_field(); ?>
  <!-- honeypot -->
  <input type="text" name="website" value="" style="display:none">

  <div class="mb-3">
    <label class="form-label">Name *</label>
    <input name="name" class="form-control" value="<?= e($_POST['name'] ?? '') ?>" required>
    <?php if(!empty($errors['name'])): ?><div class="text-danger small"><?= e($errors['name']) ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>">
    <?php if(!empty($errors['email'])): ?><div class="text-danger small"><?= e($errors['email']) ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Phone</label>
    <input name="phone" class="form-control" value="<?= e($_POST['phone'] ?? '') ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Message *</label>
    <textarea name="message" rows="6" class="form-control" required><?= e($_POST['message'] ?? '') ?></textarea>
    <?php if(!empty($errors['message'])): ?><div class="text-danger small"><?= e($errors['message']) ?></div><?php endif; ?>
  </div>

  <?php if(!empty($errors['spam'])): ?><div class="alert alert-warning">Please try again.</div><?php endif; ?>

  <button class="btn btn-primary">Send</button>
</form>
<?php include __DIR__.'/partials/footer.php'; ?>
