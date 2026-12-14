<?php
require 'auth.php';
$pageTitle = 'Projects';
$projects = $conn->query(
  "SELECT * FROM projects ORDER BY CASE type WHEN 'project' THEN 0 ELSE 1 END, sort_order, id"
);
require 'header.php';
?>
<div class="page-head">
  <h1>Projects &amp; activities</h1>
  <?php if (is_admin()): ?><a class="btn" href="project_form.php">Add new item</a><?php endif; ?>
</div>
<div class="table-wrap">
<table>
  <thead><tr><th>Type</th><th>Label</th><th>Title</th><th>Description</th><th>Order</th><?php if (is_admin()): ?><th>Actions</th><?php endif; ?></tr></thead>
  <tbody>
  <?php if ($projects->num_rows === 0): ?>
    <tr><td colspan="<?= is_admin() ? 6 : 5 ?>" class="empty">No project cards yet.</td></tr>
  <?php endif; ?>
  <?php while ($project = $projects->fetch_assoc()): ?>
    <tr>
      <td data-label="Type"><?= ucfirst(h($project['type'])) ?></td>
      <td data-label="Label"><?= h($project['label']) ?></td>
      <td data-label="Title"><?= h($project['title']) ?></td>
      <td data-label="Description"><?= h($project['description']) ?></td>
      <td data-label="Order"><?= (int)$project['sort_order'] ?></td>
      <?php if (is_admin()): ?>
      <td data-label="Actions">
        <div class="actions">
          <a class="btn small" href="project_form.php?id=<?= (int)$project['id'] ?>">Edit</a>
          <a class="btn small danger" href="process_project.php?action=delete&amp;id=<?= (int)$project['id'] ?>"
             onclick="return confirm('Are you sure you want to delete this card?')">Delete</a>
        </div>
      </td>
      <?php endif; ?>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php require 'footer.php'; ?>
