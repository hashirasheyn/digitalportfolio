<?php
require 'auth.php';
require_admin('manage_personal_info.php');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('manage_personal_info.php');

$id = (int)($_POST['id'] ?? 0);
$name  = trim($_POST['full_name'] ?? '');
$title = trim($_POST['title'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$loc   = trim($_POST['location'] ?? '');
$bio   = trim($_POST['bio'] ?? '');

if ($name === '') { flash('error', 'Full name is required.'); redirect('manage_personal_info.php'); }
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  flash('error', 'Enter a valid email address.'); redirect('manage_personal_info.php');
}

if ($id) {
  $stmt = $conn->prepare("UPDATE personal_info SET full_name=?, title=?, email=?, phone=?, location=?, bio=? WHERE id=?");
  $stmt->bind_param('ssssssi', $name, $title, $email, $phone, $loc, $bio, $id);
} else {
  $stmt = $conn->prepare("INSERT INTO personal_info (full_name, title, email, phone, location, bio) VALUES (?,?,?,?,?,?)");
  $stmt->bind_param('ssssss', $name, $title, $email, $phone, $loc, $bio);
}
$stmt->execute()
  ? flash('success', 'Personal info saved.')
  : flash('error', 'Could not save personal info.');
redirect('manage_personal_info.php');
