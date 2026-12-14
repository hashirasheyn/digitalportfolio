<?php
require 'auth.php';
$pageTitle = 'Skills';
$skills = $conn->query("SELECT * FROM skills ORDER BY proficiency DESC");
require 'header.php';
?>
<div class="page-head"><h1>Skills</h1><?php if (is_admin()): ?><a class="btn" href="skill_form.php">Add new skill</a><?php endif; ?></div>
<div class="table-wrap">
<table>
  <thead><tr><th>Skill</th><th>Category</th><th>Proficiency</th><?php if (is_admin()): ?><th>Actions</th><?php endif; ?></tr></thead>
  <tbody>
  <?php if ($skills->num_rows === 0): ?>
    <tr><td colspan="4" class="empty">No skills yet. Add your first one.</td></tr>
  <?php endif; ?>
  <?php while ($s = $skills->fetch_assoc()): ?>
    <tr>
      <td data-label="Skill"><?= h($s['name']) ?></td>
      <td data-label="Category"><?= h($s['category']) ?></td>
      <td data-label="Proficiency"><?= (int)$s['proficiency'] ?>%</td>
      <?php if (is_admin()): ?>
      <td data-label="Actions" class="actions">
        <a class="btn small" href="skill_form.php?id=<?= $s['id'] ?>">Edit</a>
        <a class="btn small danger" href="process_skill.php?action=delete&id=<?= $s['id'] ?>"
           onclick="return confirm('Are you sure you want to delete this skill?')">Delete</a>
      </td>
      <?php endif; ?>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php require 'footer.php'; ?>
