<?php
require 'auth.php';   // 1. session check
require_admin('manage_skills.php');

// Delete (GET with record ID)
if (($_GET['action'] ?? '') === 'delete') {
  $id = (int)($_GET['id'] ?? 0);
  $stmt = $conn->prepare("DELETE FROM skills WHERE id = ?");
  $stmt->bind_param('i', $id);
  $stmt->execute() && $stmt->affected_rows
    ? flash('success', 'Skill deleted.')
    : flash('error', 'Skill not found.');
  redirect('manage_skills.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('manage_skills.php');

// 2. validation
$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? '');
$prof = filter_var($_POST['proficiency'] ?? '', FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 100]]);
$back = 'skill_form.php' . ($id ? "?id=$id" : '');
if ($name === '') { flash('error', 'Skill name is required.'); redirect($back); }
if ($prof === false) { flash('error', 'Proficiency must be a number from 1 to 100.'); redirect($back); }

// 3. prepared statements
if ($id) {
  $stmt = $conn->prepare("UPDATE skills SET name=?, category=?, proficiency=? WHERE id=?");
  $stmt->bind_param('ssii', $name, $category, $prof, $id);
  $ok = 'Skill updated.';
} else {
  $stmt = $conn->prepare("INSERT INTO skills (name, category, proficiency) VALUES (?,?,?)");
  $stmt->bind_param('ssi', $name, $category, $prof);
  $ok = 'Skill added.';
}
// 4. redirect with flash message
$stmt->execute() ? flash('success', $ok) : flash('error', 'Could not save the skill.');
redirect('manage_skills.php');
