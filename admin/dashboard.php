<?php
require 'auth.php';
$pageTitle = 'Dashboard';
$skillCount = $conn->query("SELECT COUNT(*) c FROM skills")->fetch_assoc()['c'];
$expCount   = $conn->query("SELECT COUNT(*) c FROM experience")->fetch_assoc()['c'];
$projectCount = $conn->query("SELECT COUNT(*) c FROM projects")->fetch_assoc()['c'];
require 'header.php';
?>
<div class="dash">
  <div class="dash-intro">
    <h1>Dashboard</h1>
    <p>Welcome, <?= h($_SESSION['username']) ?>. Manage all your portfolio content from here. Changes show up on your public page right away.</p>
    <?php if (!is_admin()): ?><div class="alert info">You have view-only access. Ask an admin if you need to make changes.</div><?php endif; ?>
  </div>
  <div class="cards">
    <div class="card">
      <span class="icon" style="background:#70482f"><i class="fa-solid fa-user"></i></span>
      <h3>Personal Info</h3><p>Edit your name, contact details and bio</p>
      <a class="btn" href="manage_personal_info.php">Go</a>
    </div>
    <div class="card">
      <span class="icon" style="background:#a66f43"><i class="fa-solid fa-lightbulb"></i></span>
      <h3>Skills</h3><p><?= $skillCount ?> skill(s) listed</p>
      <a class="btn" href="manage_skills.php">Go</a>
    </div>
    <div class="card">
      <span class="icon" style="background:#8a5a3a"><i class="fa-solid fa-graduation-cap"></i></span>
      <h3>Experience</h3><p><?= $expCount ?> work and education entries</p>
      <a class="btn" href="manage_experience.php">Go</a>
    </div>
    <div class="card">
      <span class="icon" style="background:#70482f"><i class="fa-solid fa-folder-open"></i></span>
      <h3>Projects</h3><p><?= $projectCount ?> project and activity cards</p>
      <a class="btn" href="manage_projects.php">Go</a>
    </div>
  </div>
</div>
<?php require 'footer.php'; ?>
