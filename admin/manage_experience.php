<?php
require 'auth.php';
$pageTitle = 'Experience';
$rows = $conn->query("SELECT * FROM experience ORDER BY start_date DESC");
require 'header.php';
?>
<div class="page-head"><h1>Experience &amp; education</h1><?php if (is_admin()): ?><a class="btn" href="experience_form.php">Add new entry</a><?php endif; ?></div>
<div class="table-wrap">
<table>
  <thead><tr><th>Type</th><th>Title</th><th>Organization</th><th>Dates</th><?php if (is_admin()): ?><th>Actions</th><?php endif; ?></tr></thead>
  <tbody>
  <?php if ($rows->num_rows === 0): ?>
    <tr><td colspan="5" class="empty">No entries yet. Add your first one.</td></tr>
  <?php endif; ?>
  <?php while ($e = $rows->fetch_assoc()): ?>
    <tr>
      <td data-label="Type"><span class="tag <?= h($e['type']) ?>"><?= ucfirst(h($e['type'])) ?></span></td>
      <td data-label="Title"><?= h($e['title']) ?></td>
      <td data-label="Organization"><?= h($e['organization']) ?></td>
      <td data-label="Dates"><?= date('M Y', strtotime($e['start_date'])) ?> – <?= $e['end_date'] ? date('M Y', strtotime($e['end_date'])) : 'Present' ?></td>
      <?php if (is_admin()): ?>
      <td data-label="Actions" class="actions">
        <a class="btn small" href="experience_form.php?id=<?= $e['id'] ?>">Edit</a>
        <a class="btn small danger" href="process_experience.php?action=delete&id=<?= $e['id'] ?>"
           onclick="return confirm('Are you sure you want to delete this entry?')">Delete</a>
      </td>
      <?php endif; ?>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php require 'footer.php'; ?>
