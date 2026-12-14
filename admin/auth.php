<?php
// Include at the very top of every protected admin page.
session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require __DIR__ . '/../config/db.php';

function is_admin() { return ($_SESSION['role'] ?? '') === 'admin'; }
// Call on any page or script that changes data. Users get sent back with a message.
function require_admin($back = 'dashboard.php') {
  if (!is_admin()) { flash('error', 'Only admins can make changes.'); redirect($back); }
}
function h($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function flash($type, $msg) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }
function redirect($page) { header("Location: $page"); exit; }
function show_flash() {
  if (!empty($_SESSION['flash'])) {
    $f = $_SESSION['flash']; unset($_SESSION['flash']);
    echo '<div class="alert ' . h($f['type']) . '">' . h($f['msg']) . '</div>';
  }
}
