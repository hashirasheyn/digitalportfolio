<?php
require 'auth.php';
require_admin('manage_projects.php');

function is_valid_project_url($value) {
  if ($value === '') return true;
  if (preg_match('/[\x00-\x20\\\\]/', $value)) return false;

  $scheme = parse_url($value, PHP_URL_SCHEME);
  if ($scheme !== null) {
    return in_array(strtolower($scheme), ['http', 'https'], true)
      && filter_var($value, FILTER_VALIDATE_URL) !== false;
  }
  if (strncmp($value, '//', 2) === 0) return false;

  $path = parse_url($value, PHP_URL_PATH);
  if ($path === false) return false;
  foreach (explode('/', $path) as $segment) {
    if ($segment === '..') return false;
  }
  return true;
}

if (($_GET['action'] ?? '') === 'delete') {
  $id = (int)($_GET['id'] ?? 0);
  $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
  $stmt->bind_param('i', $id);
  $stmt->execute() && $stmt->affected_rows
    ? flash('success', 'Project card deleted.')
    : flash('error', 'Project card not found.');
  redirect('manage_projects.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('manage_projects.php');

$id = (int)($_POST['id'] ?? 0);
$type = $_POST['type'] ?? '';
$label = trim($_POST['label'] ?? '');
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$image = trim($_POST['image'] ?? '');
$imageAlt = trim($_POST['image_alt'] ?? '');
$link = trim($_POST['link'] ?? '');
$buttonText = trim($_POST['button_text'] ?? '');
$sortOrder = filter_var($_POST['sort_order'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$back = 'project_form.php' . ($id ? "?id=$id" : '');

if (!in_array($type, ['project', 'activity'], true)) {
  flash('error', 'Choose a valid card type.');
  redirect($back);
}
if ($label === '' || $title === '') {
  flash('error', 'Card label and title are required.');
  redirect($back);
}
if ($sortOrder === false) {
  flash('error', 'Display order must be a positive whole number.');
  redirect($back);
}
if (!is_valid_project_url($image) || !is_valid_project_url($link)) {
  flash('error', 'Use a safe relative path or an HTTPS/HTTP URL for images and links.');
  redirect($back);
}
if ($buttonText === '') $buttonText = $type === 'activity' ? 'Open Learning Task' : 'Open Project';

if ($id) {
  $stmt = $conn->prepare("UPDATE projects SET type=?, label=?, title=?, description=?, image=?, image_alt=?, link=?, button_text=?, sort_order=? WHERE id=?");
  $stmt->bind_param('ssssssssii', $type, $label, $title, $description, $image, $imageAlt, $link, $buttonText, $sortOrder, $id);
  $ok = 'Project card updated.';
} else {
  $stmt = $conn->prepare("INSERT INTO projects (type, label, title, description, image, image_alt, link, button_text, sort_order) VALUES (?,?,?,?,?,?,?,?,?)");
  $stmt->bind_param('ssssssssi', $type, $label, $title, $description, $image, $imageAlt, $link, $buttonText, $sortOrder);
  $ok = 'Project card added.';
}
$stmt->execute() ? flash('success', $ok) : flash('error', 'Could not save the project card.');
redirect('manage_projects.php');
