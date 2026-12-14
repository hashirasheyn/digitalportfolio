<?php
require 'auth.php';
require_admin('manage_experience.php');

if (($_GET['action'] ?? '') === 'delete') {
  $id = (int)($_GET['id'] ?? 0);
  $stmt = $conn->prepare("DELETE FROM experience WHERE id = ?");
  $stmt->bind_param('i', $id);
  $stmt->execute() && $stmt->affected_rows
    ? flash('success', 'Entry deleted.')
    : flash('error', 'Entry not found.');
  redirect('manage_experience.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('manage_experience.php');

$id    = (int)($_POST['id'] ?? 0);
$type  = in_array($_POST['type'] ?? '', ['work', 'education']) ? $_POST['type'] : 'work';
$title = trim($_POST['title'] ?? '');
$org   = trim($_POST['organization'] ?? '');
$start = $_POST['start_date'] ?? '';
$end   = ($_POST['end_date'] ?? '') ?: null;
$desc  = trim($_POST['description'] ?? '');
$back  = 'experience_form.php' . ($id ? "?id=$id" : '');

$validDate = fn($d) => (bool)DateTime::createFromFormat('Y-m-d', $d);
if ($title === '' || $org === '') { flash('error', 'Title and organization are required.'); redirect($back); }
if (!$validDate($start)) { flash('error', 'Enter a valid start date.'); redirect($back); }
if ($end && (!$validDate($end) || $end < $start)) { flash('error', 'End date must be after the start date.'); redirect($back); }

if ($id) {
  $stmt = $conn->prepare("UPDATE experience SET type=?, title=?, organization=?, start_date=?, end_date=?, description=? WHERE id=?");
  $stmt->bind_param('ssssssi', $type, $title, $org, $start, $end, $desc, $id);
  $ok = 'Entry updated.';
} else {
  $stmt = $conn->prepare("INSERT INTO experience (type, title, organization, start_date, end_date, description) VALUES (?,?,?,?,?,?)");
  $stmt->bind_param('ssssss', $type, $title, $org, $start, $end, $desc);
  $ok = 'Entry added.';
}
$stmt->execute() ? flash('success', $ok) : flash('error', 'Could not save the entry.');
redirect('manage_experience.php');
