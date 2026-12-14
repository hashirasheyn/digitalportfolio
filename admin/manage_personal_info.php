<?php
require 'auth.php';
$pageTitle = 'Personal Info';
$info = $conn->query("SELECT * FROM personal_info LIMIT 1")->fetch_assoc() ?? [];
require 'header.php';
?>
<h1>Personal Info</h1>
<form method="post" action="process_personal_info.php" class="form">
  <fieldset <?= is_admin() ? '' : 'disabled' ?>>
  <input type="hidden" name="id" value="<?= h($info['id'] ?? '') ?>">
  <label>Full name <input type="text" name="full_name" value="<?= h($info['full_name'] ?? '') ?>" required></label>
  <label>Title <input type="text" name="title" value="<?= h($info['title'] ?? '') ?>"></label>
  <label>Email <input type="email" name="email" value="<?= h($info['email'] ?? '') ?>"></label>
  <label>Phone <input type="tel" name="phone" value="<?= h($info['phone'] ?? '') ?>"></label>
  <label>Location <input type="text" name="location" value="<?= h($info['location'] ?? '') ?>"></label>
  <label>Bio <textarea name="bio" rows="5"><?= h($info['bio'] ?? '') ?></textarea></label>
  <?php if (is_admin()): ?><button type="submit" class="btn">Save changes</button><?php endif; ?>
  </fieldset>
</form>
<?php require 'footer.php'; ?>
