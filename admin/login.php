<?php
session_start();
require __DIR__ . '/../config/db.php';
$adminLogin = isset($_GET['admin']) || isset($_POST['admin_login']);
if ($adminLogin) {
  unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role']);
} elseif (!empty($_SESSION['user_id'])) {
  header('Location: dashboard.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ?");
  $stmt->bind_param('s', $username);
  $stmt->execute();
  $user = $stmt->get_result()->fetch_assoc();
  if ($user && (!$adminLogin || $user['role'] === 'admin') && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $user['role'];
    header('Location: dashboard.php'); exit;
  }
  $error = $adminLogin ? 'Admin username or password is incorrect.' : 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.dataset.theme = localStorage.getItem('portfolio-theme') === 'day' ? 'day' : 'night';</script>
<title><?= $adminLogin ? 'Admin log in' : 'Log in' ?> | My Portfolio</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="admin_style.css?v=10">
<script src="theme.js?v=3" defer></script>
</head>
<body class="login-page">
  <form method="post" class="login-box">
    <?php if ($adminLogin): ?><input type="hidden" name="admin_login" value="1"><?php endif; ?>
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to day mode" title="Switch to day mode" aria-pressed="true"><span class="theme-icon" aria-hidden="true">☼</span></button>
    <h1><?= $adminLogin ? 'Admin log in' : 'Log in' ?></h1>
    <?php if (!empty($_SESSION['flash'])): $f=$_SESSION['flash']; unset($_SESSION['flash']); ?>
      <div class="alert <?= htmlspecialchars($f['type']) ?>"><?= htmlspecialchars($f['msg']) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <label>Username <input type="text" name="username" required autofocus></label>
    <label>Password <input type="password" name="password" required></label>
    <button type="submit" class="btn">Log in</button>
    <?php if (!$adminLogin): ?><p class="switch">No account? <a href="register.php">Sign up</a></p><?php endif; ?>
  </form>
</body>
</html>
