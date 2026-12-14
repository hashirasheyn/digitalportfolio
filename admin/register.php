<?php
session_start();
require __DIR__ . '/../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
    $error = 'Username must be 3–30 letters, numbers or underscores.';
  } elseif (strlen($password) < 6) {
    $error = 'Password must be at least 6 characters.';
  } elseif ($password !== ($_POST['confirm'] ?? '')) {
    $error = 'Passwords do not match.';
  } else {
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param('s', $username);
    $check->execute();
    if ($check->get_result()->num_rows) {
      $error = 'That username is taken.';
    } else {
      // New accounts are always regular users.
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
      $stmt->bind_param('ss', $username, $hash);
      $stmt->execute();
      $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Account created. You can log in now.'];
      header('Location: login.php'); exit;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.dataset.theme = localStorage.getItem('portfolio-theme') === 'day' ? 'day' : 'night';</script>
<title>Sign up | My Portfolio</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="admin_style.css?v=10">
<script src="theme.js?v=3" defer></script>
</head>
<body class="login-page">
  <form method="post" class="login-box">
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to day mode" title="Switch to day mode" aria-pressed="true"><span class="theme-icon" aria-hidden="true">☼</span></button>
    <h1>Sign up</h1>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <label>Username <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required></label>
    <label>Password <input type="password" name="password" minlength="6" required></label>
    <label>Confirm password <input type="password" name="confirm" minlength="6" required></label>
    <button type="submit" class="btn">Create account</button>
    <p class="switch">Already have an account? <a href="login.php">Log in</a></p>
  </form>
</body>
</html>
