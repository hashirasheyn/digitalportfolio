<?php
require 'auth.php';
require_admin('manage_projects.php');
$id = (int)($_GET['id'] ?? 0);
$project = [
  'type' => 'project',
  'label' => 'School Project',
  'title' => '',
  'description' => '',
  'image' => '',
  'image_alt' => '',
  'link' => '',
  'button_text' => '',
  'sort_order' => 1,
];
if ($id) {
  $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $project = $stmt->get_result()->fetch_assoc();
  if (!$project) { flash('error', 'Project card not found.'); redirect('manage_projects.php'); }
} else {
  $stmt = $conn->prepare("SELECT COALESCE(MAX(sort_order), 0) + 1 AS next_order FROM projects WHERE type = ?");
  $stmt->bind_param('s', $project['type']);
  $stmt->execute();
  $project['sort_order'] = (int)$stmt->get_result()->fetch_assoc()['next_order'];
}
$pageTitle = $id ? 'Edit project card' : 'Add project card';
require 'header.php';
?>
<h1><?= h($pageTitle) ?></h1>
<form method="post" action="process_project.php" class="form">
  <input type="hidden" name="id" value="<?= $id ?>">
  <label>Card type
    <select name="type" required>
      <option value="project" <?= $project['type'] === 'project' ? 'selected' : '' ?>>Project</option>
      <option value="activity" <?= $project['type'] === 'activity' ? 'selected' : '' ?>>Learning activity</option>
    </select>
  </label>
  <label>Card label <input type="text" name="label" maxlength="100" value="<?= h($project['label']) ?>" required></label>
  <label>Title <input type="text" name="title" maxlength="150" value="<?= h($project['title']) ?>" required></label>
  <label>Description <textarea name="description" rows="4"><?= h($project['description']) ?></textarea></label>
  <label>Image path or HTTPS URL <input type="text" name="image" maxlength="500" value="<?= h($project['image']) ?>" placeholder="projects/example/preview.png"></label>
  <label>Image alt text <input type="text" name="image_alt" maxlength="255" value="<?= h($project['image_alt']) ?>"></label>
  <label>Button link <input type="text" name="link" maxlength="500" value="<?= h($project['link']) ?>" placeholder="projects/example/index.html"></label>
  <label>Button text <input type="text" name="button_text" maxlength="100" value="<?= h($project['button_text']) ?>" placeholder="Defaults based on card type"></label>
  <label>Display order <input type="number" name="sort_order" min="1" value="<?= (int)$project['sort_order'] ?>" required></label>
  <div class="form-actions">
    <button type="submit" class="btn"><?= $id ? 'Save changes' : 'Add item' ?></button>
    <a href="manage_projects.php" class="btn ghost">Cancel</a>
  </div>
</form>
<?php require 'footer.php'; ?>
