<?php $current = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.dataset.theme = localStorage.getItem('portfolio-theme') === 'day' ? 'day' : 'night';</script>
<title><?= h($pageTitle ?? 'Dashboard') ?> | My Portfolio</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="admin_style.css?v=10">
<script src="theme.js?v=3" defer></script>
</head>
<body>
<aside class="sidebar">
  <h2>My Portfolio</h2>
  <p class="who"><?= h($_SESSION['username']) ?> <span class="role <?= h($_SESSION['role']) ?>"><?= ucfirst(h($_SESSION['role'])) ?></span></p>
  <nav>
    <a href="dashboard.php" class="<?= $current=='dashboard.php'?'active':'' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
    <a href="manage_personal_info.php" class="<?= $current=='manage_personal_info.php'?'active':'' ?>"><i class="fa-solid fa-user"></i> Personal Info</a>
    <a href="manage_skills.php" class="<?= str_contains($current,'skill')?'active':'' ?>"><i class="fa-solid fa-screwdriver-wrench"></i> Skills</a>
    <a href="manage_experience.php" class="<?= str_contains($current,'experience')?'active':'' ?>"><i class="fa-solid fa-graduation-cap"></i> Experience</a>
    <a href="manage_projects.php" class="<?= str_contains($current,'project')?'active':'' ?>"><i class="fa-solid fa-folder-open"></i> Projects</a>
    <a href="../index.php" target="_blank"><i class="fa-solid fa-eye"></i> View site</a>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log out</a>
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to day mode" title="Switch to day mode" aria-pressed="true"><span class="theme-icon" aria-hidden="true">☼</span></button>
  </nav>
</aside>
<main class="content">
<?php show_flash(); ?>
