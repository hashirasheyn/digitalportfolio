<?php
require 'auth.php';
require_admin('manage_experience.php');
$id = (int)($_GET['id'] ?? 0);
$e = ['type' => 'work', 'title' => '', 'organization' => '', 'start_date' => '', 'end_date' => '', 'description' => ''];
if ($id) {
  $stmt = $conn->prepare("SELECT * FROM experience WHERE id = ?");
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $e = $stmt->get_result()->fetch_assoc();
  if (!$e) { flash('error', 'Entry not found.'); redirect('manage_experience.php'); }
}
$pageTitle = $id ? 'Edit entry' : 'Add entry';
require 'header.php';
?>
<h1><?= $pageTitle ?></h1>
<form method="post" action="process_experience.php" class="form">
  <input type="hidden" name="id" value="<?= $id ?>">
  <label>Type
    <select name="type">
      <option value="work" <?= $e['type']=='work'?'selected':'' ?>>Work</option>
      <option value="education" <?= $e['type']=='education'?'selected':'' ?>>Education</option>
    </select>
  </label>
  <label>Title / degree <input type="text" name="title" value="<?= h($e['title']) ?>" required></label>
  <label>Company / school <input type="text" name="organization" value="<?= h($e['organization']) ?>" required></label>
  <div class="row">
    <label>Start date <input type="date" name="start_date" value="<?= h($e['start_date']) ?>" required></label>
    <label>End date (leave blank if current) <input type="date" name="end_date" value="<?= h($e['end_date']) ?>"></label>
  </div>
  <label>Description <textarea name="description" rows="4"><?= h($e['description']) ?></textarea></label>
  <div class="form-actions">
    <button type="submit" class="btn"><?= $id ? 'Save changes' : 'Add entry' ?></button>
    <a href="manage_experience.php" class="btn ghost">Cancel</a>
  </div>
</form>
<?php require 'footer.php'; ?>
