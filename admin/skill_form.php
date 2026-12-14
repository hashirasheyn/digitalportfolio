<?php
require 'auth.php';
require_admin('manage_skills.php');
$id = (int)($_GET['id'] ?? 0);
$skill = ['name' => '', 'category' => '', 'proficiency' => 50];
if ($id) {
  $stmt = $conn->prepare("SELECT * FROM skills WHERE id = ?");
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $skill = $stmt->get_result()->fetch_assoc();
  if (!$skill) { flash('error', 'Skill not found.'); redirect('manage_skills.php'); }
}
$pageTitle = $id ? 'Edit skill' : 'Add skill';
require 'header.php';
?>
<h1><?= $pageTitle ?></h1>
<form method="post" action="process_skill.php" class="form">
  <input type="hidden" name="id" value="<?= $id ?>">
  <label>Skill name <input type="text" name="name" value="<?= h($skill['name']) ?>" required></label>
  <label>Category <input type="text" name="category" value="<?= h($skill['category']) ?>"></label>
  <label>Proficiency (1–100) <input type="number" name="proficiency" min="1" max="100" value="<?= (int)$skill['proficiency'] ?>" required></label>
  <div class="form-actions">
    <button type="submit" class="btn"><?= $id ? 'Save changes' : 'Add skill' ?></button>
    <a href="manage_skills.php" class="btn ghost">Cancel</a>
  </div>
</form>
<?php require 'footer.php'; ?>
