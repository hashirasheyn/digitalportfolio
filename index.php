<?php
require 'config/db.php';
function h($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function experience_period($entry) {
  $startYear = date('Y', strtotime($entry['start_date']));
  if (($entry['type'] ?? '') === 'education') {
    if (empty($entry['end_date'])) return $startYear . ' – Present';
    $endYear = date('Y', strtotime($entry['end_date']));
    return $startYear === $endYear ? $startYear : $startYear . ' – ' . $endYear;
  }
  return date('M Y', strtotime($entry['start_date'])) . ' – ' .
    (!empty($entry['end_date']) ? date('M Y', strtotime($entry['end_date'])) : 'Present');
}
$pageTitles = [
  'home' => 'Home',
  'about' => 'About',
  'skills' => 'Skills',
  'experience' => 'Experience',
  'projects' => 'Projects',
  'contacts' => 'Contacts',
];
$page = $_GET['page'] ?? 'home';
if (!is_string($page) || !array_key_exists($page, $pageTitles)) {
  http_response_code(404);
  $page = 'home';
}
$info = $conn->query("SELECT * FROM personal_info LIMIT 1")->fetch_assoc() ?? [];
$skills = in_array($page, ['skills', 'about'], true) ? $conn->query("SELECT * FROM skills ORDER BY proficiency DESC") : null;
$exp = in_array($page, ['about', 'experience'], true) ? $conn->query("SELECT * FROM experience ORDER BY start_date ASC, end_date ASC") : null;
$educationEntries = [];
$projectActivities = [];
$featuredProjects = [];
if (in_array($page, ['experience', 'projects'], true)) {
  $projectRows = $conn->query(
    "SELECT * FROM projects ORDER BY CASE type WHEN 'project' THEN 0 ELSE 1 END, sort_order, id"
  );
  while ($project = $projectRows->fetch_assoc()) {
    $item = [
      'label' => $project['label'],
      'title' => $project['title'],
      'description' => $project['description'],
      'image' => $project['image'],
      'imageAlt' => $project['image_alt'],
      'link' => $project['link'],
      'buttonText' => $project['button_text'],
    ];
    if ($project['type'] === 'project') {
      $featuredProjects[] = $item;
    } else {
      $projectActivities[] = $item;
    }
  }
}
if ($page === 'experience' && $exp) {
  while ($entry = $exp->fetch_assoc()) {
    if (($entry['type'] ?? 'work') === 'education') {
      $educationEntries[] = $entry;
    }
  }
  usort($educationEntries, function ($left, $right) {
    $startOrder = strcmp($left['start_date'], $right['start_date']);
    return $startOrder !== 0 ? $startOrder : strcmp($left['end_date'] ?? '', $right['end_date'] ?? '');
  });
}
$projectsAndActivities = array_merge($featuredProjects, $projectActivities);
$displayedProjectItems = $page === 'experience' ? $featuredProjects : $projectsAndActivities;
$skillGroups = [];
if ($skills) {
  while ($skill = $skills->fetch_assoc()) {
    $category = trim($skill['category'] ?? '') ?: 'Other';
    $skillGroups[$category][] = $skill;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.dataset.theme = localStorage.getItem('portfolio-theme') === 'day' ? 'day' : 'night';</script>
<title><?= h($pageTitles[$page] . ' | ' . ($info['full_name'] ?? 'Portfolio')) ?></title>
<meta name="description" content="<?= h(($info['title'] ?? 'Personal') . ' portfolio - ' . $pageTitles[$page]) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
<style>
  :root {
    --nav-height: 92px;
    --ink: #3d291f;
    --muted: #806b5d;
    --paper: #fffaf5;
    --soft: #efe3d4;
    --line: #dac7b3;
    --accent: #a66f43;
    --accent-dark: #70482f;
  }
  * { box-sizing: border-box; }
  html { scroll-behavior: smooth; }
  body {
    margin: 0;
    font-family: "DM Sans", Arial, sans-serif;
    color: var(--ink);
    background:
      radial-gradient(circle at 85% 8%, rgba(166, 111, 67, .12), transparent 24rem),
      linear-gradient(180deg, #f8efe3 0, #fffaf5 42%);
    line-height: 1.65;
  }
  a { color: inherit; text-decoration: none; }
  .container { width: min(1440px, calc(100% - 64px)); margin-inline: auto; }
  .site-header {
    background: #38271e;
    color: #fff1df;
    border-bottom: 1px solid #73523a;
  }
  main {
    --showcase-surface: #38271e;
    --showcase-raised: #493327;
    --showcase-border: #73523a;
    --showcase-text: #fff1df;
    --showcase-muted: #e0cbb6;
    --showcase-accent: #f0c391;
    --showcase-track: #604a3b;
    background: linear-gradient(rgba(33, 23, 17, .75), rgba(33, 23, 17, .75)), url("coffee.jpg") center / cover no-repeat;
    color: var(--showcase-text);
  }
  .nav {
    min-height: var(--nav-height);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
  }
  .nav-start { display: flex; align-items: center; gap: 16px; }
  .menu-toggle {
    width: 48px;
    height: 48px;
    display: grid;
    align-content: center;
    justify-items: center;
    gap: 6px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: var(--paper);
    cursor: pointer;
  }
  .menu-toggle span { width: 21px; height: 2px; border-radius: 2px; background: var(--ink); }
  .menu-toggle:hover { background: var(--soft); }
  .side-menu {
    position: fixed;
    z-index: 20;
    inset: 0 auto 0 0;
    width: min(360px, 86vw);
    padding: 28px;
    overflow-y: auto;
    background: var(--paper);
    box-shadow: 16px 0 50px rgba(61, 41, 31, .14);
    transform: translateX(-105%);
    transition: transform .25s ease;
    visibility: hidden;
  }
  .side-menu.is-open { transform: translateX(0); visibility: visible; }
  .menu-backdrop {
    position: fixed;
    z-index: 19;
    inset: 0;
    background: rgba(61, 41, 31, .42);
  }
  .menu-backdrop[hidden] { display: none; }
  .menu-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 32px; }
  .menu-head h2 { margin: 0; font: 800 1.35rem "Manrope", sans-serif; }
  .menu-close {
    width: 42px;
    height: 42px;
    border: 1px solid var(--line);
    border-radius: 12px;
    background: transparent;
    color: var(--ink);
    font: inherit;
    font-size: 1.5rem;
    cursor: pointer;
  }
  .menu-links { display: grid; gap: 10px; }
  .menu-links a,
  .menu-admin {
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 60px;
    padding: 9px 12px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: var(--paper);
    color: var(--muted);
    font-weight: 700;
    transition: background .18s ease, border-color .18s ease, color .18s ease;
  }
  .menu-links a:hover,
  .menu-admin:hover { background: var(--soft); border-color: var(--accent); color: var(--accent-dark); }
  .menu-links a[aria-current="page"] { background: var(--soft); border-color: var(--accent); color: var(--accent-dark); }
  .menu-icon {
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    display: grid;
    place-items: center;
    border-radius: 11px;
    background: var(--soft);
    color: var(--accent-dark);
  }
  .menu-icon svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
  .menu-links a:hover .menu-icon,
  .menu-links a[aria-current="page"] .menu-icon,
  .menu-admin:hover .menu-icon { background: var(--paper); }
  .menu-admin { width: 100%; margin-top: 24px; }
  body.menu-open { overflow: hidden; }
  .nav-links { display: flex; align-items: center; gap: 10px; font-size: .95rem; }
  .nav-links a {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border: 1px solid var(--line);
    border-radius: 10px;
    box-shadow: 0 3px 0 color-mix(in srgb, var(--line) 75%, transparent), 0 5px 10px rgba(0, 0, 0, .12);
    color: var(--muted);
    font-weight: 700;
    transition: background .18s ease, border-color .18s ease, color .18s ease, box-shadow .18s ease, transform .18s ease;
  }
  .nav-links a:hover { border-color: var(--accent); background: var(--soft); color: var(--accent); box-shadow: 0 4px 0 var(--accent), 0 7px 12px rgba(0, 0, 0, .16); transform: translateY(-2px); }
  .nav-links a:active { box-shadow: 0 1px 0 var(--accent); transform: translateY(2px); }
  .nav-links a[aria-current="page"] { border-color: var(--accent); color: var(--accent-dark); }
  .theme-toggle {
    width: 40px;
    height: 40px;
    min-height: 40px;
    display: grid;
    place-items: center;
    padding: 8px;
    border: 1px solid #73523a;
    border-radius: 999px;
    background: transparent;
    color: #e0cbb6;
    font: inherit;
    font-size: .88rem;
    font-weight: 700;
    white-space: nowrap;
    cursor: pointer;
  }
  .theme-toggle svg { display: block; width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
  .theme-toggle:hover { background: #493327; color: #fff1df; }
  .site-header .nav-links a { border-color: #73523a; color: #e0cbb6; }
  .site-header .nav-links a:hover,
  .site-header .nav-links a[aria-current="page"] { border-color: #f0c391; background: #493327; color: #f0c391; box-shadow: 0 3px 0 #60432e, 0 5px 10px rgba(0, 0, 0, .2); }
  .site-header .menu-toggle {
    border-color: #73523a;
    background: #493327;
  }
  .site-header .menu-toggle span { background: #fff1df; }
  .site-header .menu-toggle:hover { background: #5b4030; }
  .site-header .brand { color: #e2b58d; }
  .brand {
    min-width: 0;
    height: auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    background: transparent;
    font: 600 2.55rem/1 "Caveat", cursive;
    white-space: nowrap;
  }
  .hero {
    min-height: calc(100vh - var(--nav-height) - 62px);
    min-height: calc(100svh - var(--nav-height) - 62px);
    display: grid;
    grid-template-columns: 1fr;
    align-items: center;
    padding: 54px 0 72px;
  }
  .home-hero {
    min-height: calc(100vh - var(--nav-height) - 62px);
    min-height: calc(100svh - var(--nav-height) - 62px);
    display: grid;
    grid-template-columns: minmax(0, 1.25fr) minmax(300px, .75fr);
    align-items: center;
    gap: clamp(32px, 5vw, 76px);
    padding: 52px 0 64px;
  }
  .home-copy { min-width: 0; }
  .home-kicker {
    margin: 0 0 20px;
    color: var(--showcase-accent);
    font-size: .82rem;
    font-weight: 800;
    letter-spacing: .16em;
    text-transform: uppercase;
  }
  .home-title {
    margin: 0;
    color: var(--showcase-text);
    font: 800 clamp(3.2rem, 6.7vw, 6.5rem)/.98 "Manrope", sans-serif;
    letter-spacing: -.065em;
  }
  .home-title span { display: block; }
  .home-bio {
    max-width: 760px;
    margin: 28px 0 38px;
    color: var(--showcase-muted);
    font-size: clamp(1.05rem, 1.35vw, 1.25rem);
    line-height: 1.7;
  }
  .home-actions { align-items: center; gap: 24px; }
  .home-actions .button.primary { min-height: 58px; border-radius: 999px; padding: 14px 26px; }
  .home-message {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 42px;
    border-bottom: 1px solid var(--showcase-accent);
    color: var(--showcase-text);
    font-weight: 600;
  }
  .home-message:hover { color: var(--showcase-accent); }
  .home-photo-card {
    justify-self: end;
    width: min(100%, 440px);
    margin: 0;
    padding: 22px;
    border: 1px solid var(--showcase-border);
    border-radius: 28px;
    background: var(--showcase-surface);
  }
  .home-photo {
    display: block;
    width: 100%;
    aspect-ratio: 1 / 1;
    border-radius: 20px;
    background: #fff;
    object-fit: cover;
  }
  .home-photo-card figcaption {
    margin-top: 20px;
    color: var(--showcase-text);
    font-size: .95rem;
    font-style: italic;
    text-align: center;
  }
  .about-page .hero { min-height: auto; padding: 64px 0 36px; }
  .about-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; padding-bottom: 42px; }
  .about-card {
    padding: 24px 28px;
    border: 1px solid var(--showcase-border);
    border-radius: 18px;
    background: var(--showcase-surface);
  }
  .about-card h2 { margin: 0 0 14px; color: var(--showcase-accent); font: 800 1.35rem "Manrope", sans-serif; }
  .about-card p, .about-card li { color: var(--showcase-muted); }
  .about-card p { margin: 0; }
  .about-card p + p { margin-top: 12px; }
  .about-skill-groups { display: grid; gap: 14px; }
  .about-skill-group h3 { margin: 0 0 8px; color: var(--showcase-text); font-size: .94rem; }
  .about-skill-list { display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; list-style: none; }
  .about-skill-list li { padding: 6px 10px; border-radius: 999px; background: var(--showcase-raised); color: var(--showcase-text); font-size: .85rem; font-weight: 600; }
  .about-profile { display: flex; align-items: center; gap: 18px; margin-bottom: 22px; }
  .profile-photo {
    width: 112px;
    height: 112px;
    flex: 0 0 112px;
    border: 2px solid var(--showcase-border);
    border-radius: 50%;
    background: #fff;
    object-fit: cover;
  }
  .about-profile p { margin: 0; }
  .about-facts { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px 20px; margin: 22px 0 0; }
  .about-fact { padding-top: 10px; border-top: 1px solid var(--showcase-border); }
  .about-fact dt { color: var(--showcase-muted); font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; }
  .about-fact dd { margin: 4px 0 0; color: var(--showcase-text); overflow-wrap: anywhere; }
  .about-journey { grid-column: 1 / -1; }
  .journey-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; }
  .journey-entry { padding: 18px; border: 1px solid var(--showcase-border); border-radius: 14px; background: var(--showcase-raised); }
  .journey-entry h3 { margin: 10px 0 4px; color: var(--showcase-text); font-size: 1.05rem; }
  .journey-entry p { color: var(--showcase-muted); font-size: .9rem; }
  .journey-date { margin-top: 10px !important; font-size: .82rem !important; }
  .about-interests { display: block; grid-column: 1 / -1; min-height: 0; padding: 0; }
  .interests-heading { margin: 4px 0 30px; }
  .interests-kicker {
    margin: 0 0 10px;
    color: var(--showcase-accent);
    font-size: .8rem;
    font-weight: 800;
    letter-spacing: .16em;
    text-transform: uppercase;
  }
  .interests-heading h2 {
    margin: 0;
    color: var(--showcase-text);
    font: 800 clamp(2.4rem, 4vw, 3.5rem)/1.08 "Manrope", sans-serif;
    letter-spacing: -.05em;
  }
  .interest-category + .interest-category { margin-top: 40px; }
  .interest-category-title {
    margin: 0 0 18px;
    color: var(--showcase-text);
    font: 700 1.45rem "Manrope", sans-serif;
  }
  .interest-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
  .interest-card {
    overflow: hidden;
    border: 1px solid var(--showcase-border);
    border-radius: 22px;
    background: var(--showcase-surface);
  }
  .interest-art {
    min-height: 260px;
    display: grid;
    place-items: center;
    background: var(--showcase-raised);
    color: var(--showcase-accent);
  }
  .interest-art img { display: block; width: 100%; height: 260px; object-fit: cover; }
  .interest-art svg {
    width: 96px;
    height: 96px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.5;
    stroke-linecap: round;
    stroke-linejoin: round;
  }
  .interest-card h3 {
    margin: 0;
    padding: 20px 20px 12px;
    color: var(--showcase-text);
    font: 700 1.15rem "DM Sans", sans-serif;
  }
  .interest-details { border-top: 1px solid var(--showcase-border); }
  .interest-details summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 20px;
    color: var(--showcase-accent);
    font-weight: 700;
    cursor: pointer;
    list-style: none;
  }
  .interest-details summary::-webkit-details-marker { display: none; }
  .interest-details summary::after { content: "+"; font-size: 1.25rem; line-height: 1; }
  .interest-details[open] summary::after { content: "−"; }
  .interest-details p { margin: 0; padding: 0 20px 20px; color: var(--showcase-muted); font-size: .92rem; }
  .eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 16px;
    color: var(--accent-dark);
    font-size: .78rem;
    font-weight: 800;
    letter-spacing: .12em;
    text-transform: uppercase;
  }
  .eyebrow::before { content: ""; width: 28px; height: 2px; background: var(--accent); }
  .hero h1 {
    max-width: 760px;
    margin: 0;
    font-family: "Manrope", sans-serif;
    font-size: clamp(3.1rem, 7vw, 6.4rem);
    line-height: .98;
    letter-spacing: -.065em;
  }
  .hero h1 span { display: block; color: var(--accent); }
  .hero-role {
    margin: 22px 0 10px;
    color: var(--ink);
    font-size: clamp(1.15rem, 2vw, 1.45rem);
    font-weight: 700;
  }
  .hero-bio {
    max-width: 620px;
    margin: 0 0 28px;
    color: var(--muted);
    font-size: 1.05rem;
  }
  main .eyebrow { color: var(--showcase-accent); }
  main .eyebrow::before { background: var(--showcase-accent); }
  main .hero h1 { color: var(--showcase-text); }
  main .hero h1 span { color: var(--showcase-accent); }
  main .hero-role { color: var(--showcase-text); }
  main .hero-bio { color: var(--showcase-muted); }
  .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; }
  .button {
    min-height: 46px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    padding: 10px 18px;
    font-weight: 700;
  }
  .button.primary { background: var(--ink); color: var(--paper); }
  .button.primary:hover { background: var(--accent-dark); }
  .button.secondary { border: 1px solid var(--line); background: var(--paper); }
  main .button.primary { background: #e2b58d; color: #38271e; }
  main .button.primary:hover { background: #f0c391; }
  main .button.secondary { border-color: var(--showcase-border); background: var(--showcase-surface); color: var(--showcase-text); }
  section {
    min-height: calc(100vh - var(--nav-height) - 62px);
    min-height: calc(100svh - var(--nav-height) - 62px);
    display: flex;
    align-items: center;
    padding: 76px 0;
  }
  .section-head {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 32px;
  }
  .section-head h2 {
    margin: 0;
    font-family: "Manrope", sans-serif;
    font-size: clamp(2rem, 4vw, 3.2rem);
    line-height: 1.05;
    letter-spacing: -.04em;
  }
  .section-index { color: #a28d7d; font-size: .85rem; font-weight: 700; }
  .showcase-section {
    background: transparent;
    color: var(--showcase-text);
  }
  .showcase-intro { max-width: 760px; margin: 0 auto 36px; text-align: center; }
  .showcase-intro h1 {
    margin: 0;
    color: var(--showcase-accent);
    font-family: "Manrope", sans-serif;
    font-size: clamp(2.2rem, 4vw, 3.2rem);
    line-height: 1.1;
  }
  .showcase-intro p { max-width: 700px; margin: 16px auto 0; color: var(--showcase-muted); }
  .skill-groups {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
  }
  .experience-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
  }
  .experience-categories { display: grid; gap: 36px; }
  .experience-category { min-height: 0; display: block; padding: 0; }
  .experience-category-title {
    margin: 0 0 18px;
    color: var(--showcase-accent);
    font: 800 1.5rem "Manrope", sans-serif;
  }
  .activity-folder-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 24px; }
  .activity-folder-card {
    min-height: 150px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    padding: 20px;
    border: 1px solid var(--showcase-border);
    border-radius: 18px;
    background: var(--showcase-surface);
  }
  .activity-project-logo { width: 100%; height: 84px; margin-bottom: 14px; object-fit: contain; object-position: left center; }
  .activity-folder-card > div { display: flex; flex: 1; flex-direction: column; }
  .activity-folder-card .tag { margin-bottom: 16px; }
  .activity-folder-card h3 { margin: 0; color: var(--showcase-text); font-size: 1rem; line-height: 1.4; }
  .activity-folder-card p { margin: 8px 0 0; color: var(--showcase-muted); font-size: .86rem; }
  .activity-task-link {
    align-self: flex-start;
    min-height: 38px;
    margin-top: auto;
    padding: 7px 12px;
    font-size: .82rem;
  }
  .experience-empty {
    min-height: 160px;
    display: grid;
    place-items: center;
    margin: 0;
    padding: 28px;
    border: 1px dashed var(--showcase-border);
    border-radius: 18px;
    color: var(--showcase-muted);
    text-align: center;
  }
  .showcase-card {
    min-height: 320px;
    padding: 28px;
    border: 1px solid var(--showcase-border);
    border-radius: 20px;
    background: var(--showcase-surface);
    box-shadow: 0 14px 32px rgba(16, 10, 7, .18);
  }
  .showcase-card-head {
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 54px;
    margin-bottom: 22px;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--showcase-border);
  }
  .showcase-number {
    width: 34px;
    height: 34px;
    flex: 0 0 34px;
    display: inline-grid;
    place-items: center;
    border: 1px solid var(--showcase-accent);
    border-radius: 50%;
    background: var(--showcase-raised);
    color: var(--showcase-accent);
    font-weight: 800;
  }
  .showcase-card-head h2 { margin: 0; color: var(--showcase-accent); font-size: 1.2rem; line-height: 1.3; }
  .skill-items { display: grid; gap: 16px; }
  .skill-item {
    padding: 16px 18px;
    border: 1px solid var(--showcase-border);
    border-radius: 14px;
    background: var(--showcase-raised);
  }
  .skill-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
  .skill-name { color: var(--showcase-text); font-weight: 700; }
  .skill-value {
    flex: 0 0 auto;
    border-radius: 999px;
    padding: 2px 10px;
    background: #5b4030;
    color: var(--showcase-accent);
    font-size: .82rem;
    font-weight: 700;
  }
  .bar { height: 8px; margin-top: 12px; overflow: hidden; border-radius: 999px; background: var(--showcase-track); }
  .bar span {
    display: block;
    height: 100%;
    border-radius: inherit;
    background: linear-gradient(90deg, #bd7845, #f0c391);
  }
  .experience-card h3 { margin: 0; color: var(--showcase-text); font-size: 1.2rem; line-height: 1.35; }
  .experience-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 12px; color: var(--showcase-muted); font-size: .84rem; }
  .experience-organization { margin: 16px 0 0; color: var(--showcase-accent); font-weight: 700; }
  .experience-description { margin: 14px 0 0; color: var(--showcase-muted); }
  .tag {
    width: fit-content;
    border-radius: 999px;
    padding: 4px 9px;
    background: #5b4030;
    color: var(--showcase-accent);
    font-size: .72rem;
    font-weight: 800;
    text-transform: uppercase;
  }
  .tag.education { background: #6a4b31; color: var(--showcase-text); }
  footer {
    border-top: 1px solid #73523a;
    background: #38271e;
    color: #fff1df;
  }
  .footer-inner {
    min-height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    color: #e0cbb6;
    font-size: .88rem;
  }
  .footer-links { display: flex; gap: 14px; }
  .footer-links a { color: #f0c391; }
  .footer-links a:hover { color: #fff1df; }
  .empty { grid-column: 1 / -1; color: var(--showcase-muted); }
  .placeholder-section { background: transparent; }
  .placeholder-card {
    max-width: 720px;
    padding: 28px;
    border: 1px solid var(--showcase-border);
    border-radius: 16px;
    background: var(--showcase-surface);
    color: var(--showcase-muted);
  }
  .placeholder-card p { margin: 0; }
  .contact-section { display: block; padding-block: 74px; }
  .contact-heading { margin-bottom: 48px; }
  .contact-kicker {
    margin: 0 0 10px;
    color: var(--showcase-accent);
    font-size: .82rem;
    font-weight: 800;
    letter-spacing: .16em;
    text-transform: uppercase;
  }
  .contact-heading h1 {
    margin: 0;
    color: var(--showcase-text);
    font: 800 clamp(3.2rem, 7vw, 6.4rem)/1 "Manrope", sans-serif;
    letter-spacing: -.065em;
  }
  .contact-heading > p:last-child { margin: 20px 0 0; color: var(--showcase-muted); font-size: 1.1rem; }
  .contact-form {
    display: grid;
    gap: 24px;
    padding: clamp(24px, 4vw, 48px);
    border: 1px solid var(--showcase-border);
    border-radius: 24px;
    background: var(--showcase-surface);
  }
  .contact-field { display: grid; gap: 10px; color: var(--showcase-text); font-weight: 700; }
  .contact-field input,
  .contact-field select,
  .contact-field textarea {
    width: 100%;
    min-height: 58px;
    border: 1px solid var(--showcase-border);
    border-radius: 12px;
    padding: 14px 16px;
    background: var(--showcase-raised);
    color: var(--showcase-text);
    font: 400 1rem "DM Sans", Arial, sans-serif;
  }
  .contact-field textarea { min-height: 230px; resize: vertical; }
  .contact-field input::placeholder,
  .contact-field textarea::placeholder { color: var(--showcase-muted); opacity: .8; }
  .contact-field input:focus,
  .contact-field select:focus,
  .contact-field textarea:focus { outline: 2px solid var(--showcase-accent); outline-offset: 2px; }
  .contact-options {
    display: grid;
    gap: 14px;
    margin: 0;
    padding: 18px 20px 20px;
    border: 1px solid var(--showcase-border);
    border-radius: 16px;
    color: var(--showcase-text);
  }
  .contact-options legend { padding: 0 8px; color: var(--showcase-text); font-weight: 700; }
  .contact-options label { display: flex; align-items: center; gap: 12px; font-weight: 500; }
  .contact-options input { width: 18px; height: 18px; margin: 0; accent-color: var(--showcase-accent); }
  .contact-submit { width: fit-content; min-height: 52px; border: 0; border-radius: 999px; padding: 13px 26px; font: inherit; font-weight: 700; cursor: pointer; }
  .contact-status { margin: 0; color: var(--showcase-muted); }
  .contact-details { display: flex; flex-wrap: wrap; gap: 14px 28px; color: var(--showcase-muted); }
  .contact-details a { color: var(--showcase-accent); font-weight: 700; }
  :focus-visible { outline: 3px solid rgba(166,111,67,.35); outline-offset: 3px; }
  @media (max-width: 800px) {
    :root { --nav-height: 84px; }
    .container { width: min(100% - 32px, 1440px); }
    .nav { gap: 12px; }
    .nav-start { gap: 10px; }
    .nav-links { gap: 16px; font-size: .88rem; }
    .hero { min-height: calc(100vh - var(--nav-height) - 62px); min-height: calc(100svh - var(--nav-height) - 62px); grid-template-columns: 1fr; padding: 64px 0 48px; }
    .hero h1 { font-size: clamp(3.2rem, 15vw, 5.2rem); }
    .home-hero { min-height: auto; grid-template-columns: 1fr; gap: 42px; padding: 64px 0 56px; }
    .home-title { font-size: clamp(3.2rem, 11vw, 5.2rem); }
    .home-photo-card { justify-self: center; width: min(100%, 420px); }
    section { padding: 56px 0; }
    .skill-groups, .experience-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .activity-folder-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .about-grid { grid-template-columns: 1fr; }
    .about-journey { grid-column: auto; }
    .about-interests { grid-column: auto; }
    .interest-cards { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
    .interest-art { min-height: 220px; }
    .interest-art img { height: 220px; }
  }
  @media (max-width: 520px) {
    :root { --nav-height: 76px; }
    .nav { min-height: var(--nav-height); }
    .menu-toggle { width: 44px; height: 44px; }
    .brand { font-size: 2.2rem; }
    .nav-links { gap: 8px; font-size: .78rem; }
    .nav-links a { padding-inline: 8px; }
    .home-hero { padding-block: 48px; }
    .home-title { font-size: clamp(2.8rem, 12vw, 4.2rem); }
    .home-photo-card { padding: 16px; border-radius: 22px; }
    .home-photo { border-radius: 16px; }
    .home-actions { gap: 16px; }
    .skill-groups, .experience-grid { grid-template-columns: 1fr; }
    .activity-folder-grid { grid-template-columns: 1fr; }
    .about-facts { grid-template-columns: 1fr; }
    .about-profile { align-items: flex-start; gap: 14px; }
    .profile-photo { width: 88px; height: 88px; flex-basis: 88px; }
    .footer-inner { align-items: flex-start; flex-direction: column; justify-content: center; gap: 8px; }
  }
  :root[data-theme="night"] {
    --ink: #fff1df;
    --muted: #d0baa2;
    --paper: #17100c;
    --soft: #241911;
    --line: #5a402c;
    --accent: #f2c18c;
    --accent-dark: #e3b17f;
  }
  :root[data-theme="night"] body { background: #0b0806; color: var(--ink); }
  :root[data-theme="night"] main {
    --showcase-surface: #21160f;
    --showcase-raised: #302116;
    --showcase-border: #5a402c;
    --showcase-text: #fff6eb;
    --showcase-muted: #e2cfbb;
    --showcase-accent: #f5c58e;
    --showcase-track: #493629;
    background: linear-gradient(rgba(16, 11, 8, .75), rgba(16, 11, 8, .75)), url("coffee.jpg") center / cover no-repeat;
    color: var(--showcase-text);
  }
  :root[data-theme="night"] .site-header,
  :root[data-theme="night"] footer { background: #21160f; border-color: #5a402c; }
  :root[data-theme="night"] .site-header .nav-links a { border-color: #5a402c; color: #e2cfbb; }
  :root[data-theme="night"] .site-header .nav-links a:hover,
  :root[data-theme="night"] .site-header .nav-links a[aria-current="page"] { border-color: #f5c58e; background: #302116; color: #f5c58e; box-shadow: 0 3px 0 #493629, 0 5px 10px rgba(0, 0, 0, .24); }
  :root[data-theme="night"] .site-header .menu-toggle { background: #302116; border-color: #5a402c; }
  :root[data-theme="night"] .site-header .menu-toggle span { background: #fff6eb; }
  :root[data-theme="night"] .site-header .menu-toggle:hover { background: #493629; }
  :root[data-theme="night"] .site-header .brand { background: transparent; color: #f5c58e; }
  :root[data-theme="night"] .site-header .theme-toggle { color: #e2cfbb; border-color: #5a402c; }
  :root[data-theme="night"] .site-header .theme-toggle:hover { color: #fff6eb; background: #302116; }
  :root[data-theme="night"] footer .footer-inner { color: #e2cfbb; }
  :root[data-theme="night"] .footer-links a { color: #f5c58e; }
  :root[data-theme="night"] .footer-links a:hover { color: #fff6eb; }
  :root[data-theme="day"] {
    --ink: #3d291f;
    --muted: #806b5d;
    --paper: #fffaf5;
    --soft: #efe3d4;
    --line: #dac7b3;
    --accent: #a66f43;
    --accent-dark: #70482f;
  }
  :root[data-theme="day"] body { background: #f1e7dc; color: var(--ink); }
  :root[data-theme="day"] main {
    --showcase-surface: #fffaf5;
    --showcase-raised: #f7eee4;
    --showcase-border: #dac7b3;
    --showcase-text: #3d291f;
    --showcase-muted: #806b5d;
    --showcase-accent: #70482f;
    --showcase-track: #e5d5c3;
    background: linear-gradient(rgba(241, 231, 220, .75), rgba(241, 231, 220, .75)), url("coffee.jpg") center / cover no-repeat;
    color: var(--showcase-text);
  }
  :root[data-theme="day"] .site-header,
  :root[data-theme="day"] footer { background: #fffaf5; border-color: #dac7b3; }
  :root[data-theme="day"] .site-header { color: #3d291f; }
  :root[data-theme="day"] .site-header .nav-links a { border-color: #dac7b3; color: #806b5d; }
  :root[data-theme="day"] .site-header .nav-links a:hover,
  :root[data-theme="day"] .site-header .nav-links a[aria-current="page"] { border-color: #a66f43; background: #efe3d4; color: #70482f; box-shadow: 0 3px 0 #c6a889, 0 5px 10px rgba(61, 41, 31, .12); }
  :root[data-theme="day"] .site-header .menu-toggle { background: #fffaf5; border-color: #dac7b3; }
  :root[data-theme="day"] .site-header .menu-toggle span { background: #3d291f; }
  :root[data-theme="day"] .site-header .menu-toggle:hover { background: #efe3d4; }
  :root[data-theme="day"] .site-header .brand { background: transparent; color: #70482f; }
  :root[data-theme="day"] .site-header .theme-toggle { color: #70482f; border-color: #dac7b3; }
  :root[data-theme="day"] .site-header .theme-toggle:hover { background: #efe3d4; color: #3d291f; }
  :root[data-theme="day"] footer .footer-inner { color: #806b5d; }
  :root[data-theme="day"] .footer-links a { color: #70482f; }
  :root[data-theme="day"] .footer-links a:hover { color: #3d291f; }
  :root[data-theme="day"] main .button.primary { background: #70482f; color: #fffaf5; }
  :root[data-theme="day"] main .button.primary:hover { background: #5d3b27; }
  :root[data-theme="day"] .showcase-number { background: #efe3d4; border-color: #a66f43; color: #70482f; }
  :root[data-theme="day"] .skill-value,
  :root[data-theme="day"] .tag { background: #efe3d4; color: #70482f; }
  :root[data-theme="day"] .tag.education { background: #d7bea1; color: #66422c; }
  :root[data-theme="day"] .bar span { background: linear-gradient(90deg, #70482f, #a66f43); }
  :root[data-theme="night"] .site-header .menu-toggle,
  :root[data-theme="night"] .nav-links a[aria-current="page"],
  :root[data-theme="night"] main .button.secondary { background-color: color-mix(in srgb, var(--showcase-surface) 50%, transparent); }
  :root[data-theme="night"] .site-header .nav-links a:hover,
  :root[data-theme="night"] .site-header .nav-links a[aria-current="page"] { background-color: color-mix(in srgb, #302116 50%, transparent); }
  :root[data-theme="night"] main .button.primary { background-color: color-mix(in srgb, #e2b58d 50%, transparent); }
  :root[data-theme="night"] .about-card,
  :root[data-theme="night"] .interest-card,
  :root[data-theme="night"] .activity-folder-card,
  :root[data-theme="night"] .showcase-card,
  :root[data-theme="night"] .home-photo-card,
  :root[data-theme="night"] .placeholder-card,
  :root[data-theme="night"] .contact-form { background-color: color-mix(in srgb, var(--showcase-surface) 50%, transparent); }
  :root[data-theme="night"] .journey-entry,
  :root[data-theme="night"] .skill-item,
  :root[data-theme="night"] .showcase-number { background-color: color-mix(in srgb, var(--showcase-raised) 50%, transparent); }
  :root[data-theme="night"] .interest-art { background-color: color-mix(in srgb, var(--showcase-raised) 50%, transparent); }
  :root[data-theme="night"] .skill-value,
  :root[data-theme="night"] .tag { background-color: color-mix(in srgb, #5b4030 50%, transparent); }
  :root[data-theme="night"] .tag.education { background-color: color-mix(in srgb, #6a4b31 50%, transparent); }
  :root[data-theme="night"] .contact-field input,
  :root[data-theme="night"] .contact-field select,
  :root[data-theme="night"] .contact-field textarea,
  :root[data-theme="night"] .contact-options { background-color: color-mix(in srgb, var(--showcase-raised) 50%, transparent); }
  :root[data-theme="day"] .site-header .menu-toggle,
  :root[data-theme="day"] .nav-links a[aria-current="page"],
  :root[data-theme="day"] main .button.secondary { background-color: color-mix(in srgb, var(--showcase-surface) 50%, transparent); }
  :root[data-theme="day"] .site-header .nav-links a:hover,
  :root[data-theme="day"] .site-header .nav-links a[aria-current="page"] { background-color: color-mix(in srgb, #efe3d4 50%, transparent); }
  :root[data-theme="day"] main .button.primary { background-color: color-mix(in srgb, #70482f 50%, transparent); }
  :root[data-theme="day"] .about-card,
  :root[data-theme="day"] .interest-card,
  :root[data-theme="day"] .activity-folder-card,
  :root[data-theme="day"] .showcase-card,
  :root[data-theme="day"] .home-photo-card,
  :root[data-theme="day"] .placeholder-card,
  :root[data-theme="day"] .contact-form { background-color: color-mix(in srgb, var(--showcase-surface) 50%, transparent); }
  :root[data-theme="day"] .journey-entry,
  :root[data-theme="day"] .skill-item { background-color: color-mix(in srgb, var(--showcase-raised) 50%, transparent); }
  :root[data-theme="day"] .interest-art { background-color: color-mix(in srgb, var(--showcase-raised) 50%, transparent); }
  :root[data-theme="day"] .showcase-number,
  :root[data-theme="day"] .skill-value,
  :root[data-theme="day"] .tag { background-color: color-mix(in srgb, #efe3d4 50%, transparent); }
  :root[data-theme="day"] .tag.education { background-color: color-mix(in srgb, #d7bea1 50%, transparent); }
  :root[data-theme="day"] .contact-field input,
  :root[data-theme="day"] .contact-field select,
  :root[data-theme="day"] .contact-field textarea,
  :root[data-theme="day"] .contact-options { background-color: color-mix(in srgb, var(--showcase-raised) 50%, transparent); }
  @media print {
    .nav, .side-menu, .menu-backdrop, .hero-actions { display: none !important; }
    body { background: var(--paper); }
    .hero { min-height: auto; padding: 30px 0; }
    section { padding: 32px 0; }
  }
</style>
</head>
<body>
<div class="menu-backdrop" id="menuBackdrop" hidden></div>
<aside class="side-menu" id="siteMenu" aria-label="Portfolio sections" aria-hidden="true">
  <div class="menu-head">
    <h2>Explore</h2>
    <button class="menu-close" id="menuClose" type="button" aria-label="Close menu">&times;</button>
</div>
  <nav class="menu-links" aria-label="Portfolio sections">
  <a href="index.php?page=home" <?= $page === 'home' ? 'aria-current="page"' : '' ?>>
    <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m3 10 9-7 9 7"/><path d="M5 9v11h14V9M9 20v-7h6v7"/></svg></span>
    <span>Home</span>
  </a>
    <a href="index.php?page=skills" <?= $page === 'skills' ? 'aria-current="page"' : '' ?>>
      <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z"/><path d="m19 15 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z"/></svg></span>
      <span>Skills</span>
    </a>
    <a href="index.php?page=experience" <?= $page === 'experience' ? 'aria-current="page"' : '' ?>>
      <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="15" rx="2"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 11h18M10 11v2h4v-2"/></svg></span>
      <span>Experience</span>
    </a>
    <a href="index.php?page=projects" <?= $page === 'projects' ? 'aria-current="page"' : '' ?>>
      <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/><path d="M3 10h18"/></svg></span>
      <span>Projects</span>
    </a>
  </nav>
  <a class="menu-admin" href="admin/login.php?admin=1">
    <span class="menu-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/></svg></span>
    <span>Admin</span>
  </a>
</aside>
<header class="site-header">
<div class="container">
  <nav class="nav" aria-label="Main navigation">
    <div class="nav-start">
      <button class="menu-toggle" id="menuToggle" type="button" aria-label="Open portfolio menu" aria-controls="siteMenu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <a class="brand" href="index.php?page=home" aria-label="Shey's home">Shey's</a>
    </div>
    <div class="nav-links">
      <a href="index.php?page=about" <?= $page === 'about' ? 'aria-current="page"' : '' ?>>About</a>
      <a href="index.php?page=contacts" <?= $page === 'contacts' ? 'aria-current="page"' : '' ?>>Contacts</a>
      <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to day mode" title="Switch to day mode" aria-pressed="true"><span class="theme-icon" aria-hidden="true">☼</span></button>
    </div>
  </nav>

</div>
</header>
<main>
  <?php if ($page === 'home'): ?>
  <div class="container home-page">
    <header class="home-hero" id="home">
      <div class="home-copy">
        <p class="home-kicker"><?= h($info['full_name'] ?? 'Shey-Ann Priela') ?></p>
        <h1 class="home-title">
          <span>Learning,</span>
          <span>creating,</span>
          <span>and finding my path.</span>
        </h1>
        <p class="home-bio">Welcome to my personal digital portfolio. I’m an aspiring web developer who builds simple, reliable websites and grows my skills with every project.</p>
        <div class="hero-actions home-actions">
          <a class="button primary" href="index.php?page=about">Know me better</a>
          <a class="home-message" href="index.php?page=contacts">Send a message <span aria-hidden="true">→</span></a>
        </div>
      </div>
      <figure class="home-photo-card">
        <img class="home-photo" src="inda.png" alt="Portrait of <?= h($info['full_name'] ?? 'Shey-Ann Priela') ?>" fetchpriority="high">
        <figcaption>“Small progress is still progress.”</figcaption>
      </figure>
    </header>
  </div>
  <?php elseif ($page === 'about'): ?>
  <div class="container about-page">
  <header class="hero" id="about">
    <div>
      <p class="eyebrow">Available for opportunities</p>
      <h1>Hello, I'm <span><?= h($info['full_name'] ?? 'Your Name') ?>.</span></h1>
      <p class="hero-role">BSIT Student | Aspiring Web Developer</p>
      <p class="hero-bio">I’m learning web development through my studies and hands-on school projects, building my skills one step at a time.</p>
      <div class="hero-actions">
        <?php if (!empty($info['email'])): ?>
          <a class="button primary" href="mailto:<?= h($info['email']) ?>">Get in touch</a>
        <?php endif ?>
        <a class="button secondary" href="index.php?page=experience">View my work</a>
      </div>
    </div>
  </header>
  <div class="about-grid">
    <article class="about-card">
      <h2>About me</h2>
      <div class="about-profile">
        <img class="profile-photo" src="inda.png" alt="Portrait of <?= h($info['full_name'] ?? 'Shey-Ann Priela') ?>" loading="lazy">
        <p>I’m a BSIT student interested in technology and web development. I enjoy learning by trying new ideas and improving through each project.</p>
      </div>
      <dl class="about-facts">
        <div class="about-fact"><dt>Role</dt><dd>BSIT Student</dd></div>
        <?php if (!empty($info['location'])): ?><div class="about-fact"><dt>Based in</dt><dd><?= h($info['location']) ?></dd></div><?php endif ?>
        <?php if (!empty($info['email'])): ?><div class="about-fact"><dt>Email</dt><dd><?= h($info['email']) ?></dd></div><?php endif ?>
        <?php if (!empty($info['phone'])): ?><div class="about-fact"><dt>Phone</dt><dd><?= h($info['phone']) ?></dd></div><?php endif ?>
      </dl>
    </article>
    <article class="about-card">
      <h2>What I do</h2>
      <p>I’m learning how websites are planned, designed, and built.</p>
      <p>Through coursework and school projects, I practice creating pages, adding features, and working with data while continuing to grow my skills.</p>
    </article>
    <article class="about-card about-journey">
      <h2>My journey</h2>
      <div class="journey-list">
        <?php $hasJourney = false; while ($e = $exp->fetch_assoc()):
          $hasJourney = true;
          $type = $e['type'] ?? 'work';
        ?>
          <div class="journey-entry">
            <span class="tag <?= h($type) ?>"><?= h(ucfirst($type)) ?></span>
            <h3><?= h($e['title']) ?></h3>
            <p><?= h($e['organization']) ?></p>
            <?php if (!empty($e['description'])): ?><p><?= nl2br(h($e['description'])) ?></p><?php endif ?>
            <p class="journey-date"><?= h(experience_period($e)) ?></p>
          </div>
        <?php endwhile ?>
        <?php if (!$hasJourney): ?><p>No work or education entries have been added yet.</p><?php endif ?>
      </div>
    </article>
    <article class="about-card">
      <h2>Objectives</h2>
      <p>My goal is to build a strong foundation in web development and grow into a capable developer.</p>
      <p>I want to strengthen my understanding of front-end design, PHP, databases, and user-friendly experiences by applying what I learn to practical projects.</p>
      <p>I also aim to improve my problem-solving and teamwork skills, learning from each project as I prepare for future opportunities.</p>
    </article>
    <article class="about-card">
      <h2>Skills</h2>
      <?php if ($skillGroups): ?>
        <div class="about-skill-groups">
          <?php foreach ($skillGroups as $category => $items): ?>
            <div class="about-skill-group">
              <h3><?= h($category) ?></h3>
              <ul class="about-skill-list">
                <?php foreach ($items as $skill): ?>
                  <li><?= h($skill['name']) ?></li>
                <?php endforeach ?>
              </ul>
            </div>
          <?php endforeach ?>
        </div>
      <?php else: ?>
        <p>I’m building my skills through coursework and practice.</p>
      <?php endif ?>
    </article>
    <section class="about-interests" aria-labelledby="interests-title">
      <header class="interests-heading">
        <p class="interests-kicker">A few things I like</p>
        <h2 id="interests-title">A little about what I love.</h2>
      </header>
      <div class="interest-category">
        <h3 class="interest-category-title">Personal</h3>
        <div class="interest-cards">
        <article class="interest-card">
          <div class="interest-art">
            <img src="bini.jpg" alt="BINI performing together" loading="lazy">
          </div>
          <h3>Fav Group</h3>
          <details class="interest-details">
            <summary>Why I like it</summary>
            <p>I’ve been drawn to BINI since 2024. Their lively music, distinct personalities, and energetic performances make them fun to follow. I also admire the teamwork and persistence they show on stage, and their songs bring a little extra joy and encouragement to my day.</p>
          </details>
        </article>
        <article class="interest-card">
          <div class="interest-art">
            <img src="lilies.jpg" alt="Pink lilies in bloom" loading="lazy">
          </div>
          <h3>Fav Flower</h3>
          <details class="interest-details">
            <summary>Why I like it</summary>
            <p>I love lilies for their graceful shape and calm, elegant appearance. They’re often associated with hope and renewal, which makes them feel meaningful as well as beautiful.</p>
          </details>
        </article>
        <article class="interest-card">
          <div class="interest-art">
            <img src="panda.jpg" alt="Pandas among bamboo" loading="lazy">
          </div>
          <h3>Fav Animal</h3>
          <details class="interest-details">
            <summary>Why I like it</summary>
            <p>Pandas have a gentle, calm charm, and their playful nature makes them easy to love. I also like that the panda is BINI Maloi’s representative animal, which gives it an extra connection to a group I enjoy.</p>
          </details>
        </article>
        </div>
      </div>
      <div class="interest-category">
        <h3 class="interest-category-title">School-related</h3>
        <div class="interest-cards">
        <article class="interest-card">
          <div class="interest-art">
            <img src="webdev.jpg" alt="Web development graphic with code imagery" loading="lazy">
          </div>
          <h3>Web Development</h3>
          <details class="interest-details">
            <summary>Why I like it</summary>
            <p>Web development lets me turn ideas into useful, interactive experiences. I enjoy solving problems, learning new tools, and seeing a project take shape from the first line of code to the finished page.</p>
          </details>
        </article>
        <article class="interest-card">
          <div class="interest-art">
            <img src="db.jpg" alt="Database and SQL graphic" loading="lazy">
          </div>
          <h3>Database Design</h3>
          <details class="interest-details">
            <summary>Why I like it</summary>
            <p>I like how database design brings structure to information. Planning tables and relationships carefully helps make applications more organized, reliable, and easier to maintain.</p>
          </details>
        </article>
        <article class="interest-card">
          <div class="interest-art">
            <img src="ui-ux.jpg" alt="UI/UX interface design graphic" loading="lazy">
          </div>
          <h3>UI/UX Design</h3>
          <details class="interest-details">
            <summary>Why I like it</summary>
            <p>UI/UX design combines visual creativity with understanding what people need. I enjoy thinking about how to make a site clear, comfortable to use, and welcoming to different users.</p>
          </details>
        </article>
        </div>
      </div>
    </section>
  </div>
  </div>
  <?php elseif ($page === 'skills'): ?>
<section class="showcase-section" id="skills">
  <div class="container">
    <div class="showcase-intro">
      <h1>Skills &amp; expertise</h1>
      <p>Explore my skills grouped by category, with proficiency levels for each area.</p>
    </div>
    <div class="skill-groups">
      <?php if (!$skillGroups): ?>
        <p class="empty">No skills have been added yet.</p>
      <?php else: $groupIndex = 0; foreach ($skillGroups as $category => $items): $groupIndex++; ?>
        <article class="showcase-card">
          <div class="showcase-card-head">
            <span class="showcase-number"><?= $groupIndex ?></span>
            <h2><?= h($category) ?></h2>
          </div>
          <div class="skill-items">
            <?php foreach ($items as $s):
              $proficiency = max(0, min(100, (int)$s['proficiency']));
            ?>
              <div class="skill-item">
                <div class="skill-top">
                  <span class="skill-name"><?= h($s['name']) ?></span>
                  <span class="skill-value"><?= $proficiency ?>%</span>
                </div>
                <div class="bar" role="progressbar" aria-label="<?= h($s['name']) ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $proficiency ?>">
                  <span style="width:<?= $proficiency ?>%"></span>
                </div>
              </div>
            <?php endforeach ?>
          </div>
        </article>
      <?php endforeach; endif ?>
    </div>
  </div>
</section>

<?php elseif (in_array($page, ['experience', 'projects'], true)): ?>
<section class="showcase-section" id="<?= h($page) ?>">
  <div class="container">
    <div class="showcase-intro">
      <?php if ($page === 'projects'): ?>
        <h1>Projects</h1>
        <p>Explore my school projects and learning activities.</p>
      <?php else: ?>
        <h1>Experience &amp; education</h1>
        <p>A look at my education and project experience.</p>
      <?php endif ?>
    </div>
    <div class="experience-categories">
      <?php if ($page === 'experience'): ?>
      <section class="experience-category" aria-labelledby="education-heading">
        <h2 class="experience-category-title" id="education-heading">Education</h2>
        <?php if ($educationEntries): ?>
          <div class="experience-grid">
            <?php foreach ($educationEntries as $entryIndex => $e): ?>
              <article class="showcase-card experience-card">
                <div class="showcase-card-head">
                  <span class="showcase-number"><?= $entryIndex + 1 ?></span>
                  <h2><?= h($e['title']) ?></h2>
                </div>
                <div class="experience-meta">
                  <span class="tag education">Education</span>
                  <span><?= h(experience_period($e)) ?></span>
                </div>
                <p class="experience-organization"><?= h($e['organization']) ?></p>
                <?php if (!empty($e['description'])): ?><p class="experience-description"><?= nl2br(h($e['description'])) ?></p><?php endif ?>
              </article>
            <?php endforeach ?>
          </div>
        <?php else: ?>
          <p class="experience-empty">Education details will appear here when added.</p>
        <?php endif ?>
      </section>
      <?php endif ?>
      <section class="experience-category" aria-labelledby="project-experience-heading">
        <h2 class="experience-category-title" id="project-experience-heading"><?= $page === 'experience' ? 'Project Experience' : 'Projects &amp; Activities' ?></h2>
        <div class="activity-folder-grid">
          <?php foreach ($displayedProjectItems as $activity): ?>
            <article class="activity-folder-card">
              <div>
                <?php if (!empty($activity['image'])): ?>
                  <img class="activity-project-logo" src="<?= h($activity['image']) ?>" alt="<?= h($activity['imageAlt'] ?? ($activity['title'] . ' logo')) ?>" loading="lazy">
                <?php endif ?>
                <span class="tag"><?= h($activity['label']) ?></span>
                <h3><?= h($activity['title']) ?></h3>
                <p><?= h($activity['description']) ?></p>
                <?php if (!empty($activity['link'])): ?>
                  <a class="button primary activity-task-link" href="<?= h($activity['link']) ?>" target="_blank" rel="noopener noreferrer"><?= h($activity['buttonText']) ?></a>
                <?php elseif (!empty($activity['task'])): ?>
                  <a class="button primary activity-task-link" href="<?= h($activity['task']) ?>" target="_blank" rel="noopener noreferrer">Open Learning Task</a>
                <?php endif ?>
              </div>
            </article>
          <?php endforeach ?>
        </div>
      </section>
    </div>
  </div>
</section>

<?php elseif ($page === 'contacts'): ?>
<section class="contact-section" id="contacts">
  <div class="container">
    <header class="contact-heading">
      <p class="contact-kicker">Get in touch</p>
      <h1>Let’s talk.</h1>
      <p>Fill out the form below.</p>
    </header>
    <form class="contact-form" id="contactForm" data-recipient="<?= h(filter_var($info['email'] ?? '', FILTER_VALIDATE_EMAIL) ?: '') ?>">
      <label class="contact-field">
        Name
        <input type="text" name="name" autocomplete="name" placeholder="Your name" required>
      </label>
      <label class="contact-field">
        Email
        <input type="email" name="email" autocomplete="email" placeholder="you@example.com" required>
      </label>
      <fieldset class="contact-options">
        <legend>Preferred contact method</legend>
        <label><input type="radio" name="preferred_contact" value="Email" checked> Email</label>
        <label><input type="radio" name="preferred_contact" value="Message"> Message</label>
      </fieldset>
      <fieldset class="contact-options">
        <legend>Topics you’re interested in</legend>
        <label><input type="checkbox" name="topics[]" value="Web Development"> Web Development</label>
        <label><input type="checkbox" name="topics[]" value="School Projects"> School Projects</label>
        <label><input type="checkbox" name="topics[]" value="Technology"> Technology</label>
      </fieldset>
      <label class="contact-field">
        Reason for contacting
        <select name="reason" required>
          <option value="School Project" selected>School Project</option>
          <option value="Web Development">Web Development</option>
          <option value="Technology">Technology</option>
          <option value="Other">Other</option>
        </select>
      </label>
      <label class="contact-field">
        Message
        <textarea name="message" rows="7" placeholder="Write your message..." required></textarea>
      </label>
      <button class="button primary contact-submit" type="submit">Send Message</button>
      <p class="contact-status" id="contactFormStatus" role="status" aria-live="polite" hidden></p>
    </form>
    <div class="contact-details">
      <?php if (!empty($info['email'])): ?><a href="mailto:<?= h($info['email']) ?>"><?= h($info['email']) ?></a><?php endif ?>
      <?php if (!empty($info['phone'])): ?><a href="tel:<?= h($info['phone']) ?>"><?= h($info['phone']) ?></a><?php endif ?>
      <?php if (!empty($info['location'])): ?><span><?= h($info['location']) ?></span><?php endif ?>
      <?php if (empty($info['email']) && empty($info['phone']) && empty($info['location'])): ?><span>Contact details will be added here soon.</span><?php endif ?>
    </div>
  </div>
</section>
<?php endif; ?>
</main>

<footer>
  <div class="container footer-inner">
    <span>© <?= date('Y') ?> <?= h($info['full_name'] ?? 'Portfolio') ?></span>
    <div class="footer-links">
      <?php if (!empty($info['email'])): ?><a href="mailto:<?= h($info['email']) ?>"><?= h($info['email']) ?></a><?php endif ?>
      <?php if (!empty($info['location'])): ?><span><?= h($info['location']) ?></span><?php endif ?>
    </div>
  </div>
</footer>
<script src="admin/theme.js?v=3" defer></script>
<script>
  const menuToggle = document.getElementById('menuToggle');
  const menuClose = document.getElementById('menuClose');
  const siteMenu = document.getElementById('siteMenu');
  const menuBackdrop = document.getElementById('menuBackdrop');

  function setMenuOpen(isOpen) {
    menuToggle.setAttribute('aria-expanded', String(isOpen));
    menuToggle.setAttribute('aria-label', isOpen ? 'Close portfolio menu' : 'Open portfolio menu');
    siteMenu.setAttribute('aria-hidden', String(!isOpen));
    siteMenu.classList.toggle('is-open', isOpen);
    menuBackdrop.hidden = !isOpen;
    document.body.classList.toggle('menu-open', isOpen);
    if (isOpen) menuClose.focus();
    else menuToggle.focus();
  }

  menuToggle.addEventListener('click', function () {
    setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
  });
  menuClose.addEventListener('click', function () { setMenuOpen(false); });
  menuBackdrop.addEventListener('click', function () { setMenuOpen(false); });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') setMenuOpen(false);
  });

  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function (event) {
      event.preventDefault();
      const status = document.getElementById('contactFormStatus');
      const recipient = contactForm.dataset.recipient;
      if (!recipient) {
        status.textContent = 'A contact email has not been configured yet.';
        status.hidden = false;
        return;
      }

      const formData = new FormData(contactForm);
      const topics = formData.getAll('topics[]');
      const body = [
        `Name: ${formData.get('name')}`,
        `Email: ${formData.get('email')}`,
        `Preferred contact method: ${formData.get('preferred_contact')}`,
        `Topics: ${topics.length ? topics.join(', ') : 'Not specified'}`,
        `Reason: ${formData.get('reason')}`,
        '',
        formData.get('message')
      ].join('\n');
      const subject = `Portfolio contact: ${formData.get('name')}`;
      window.location.href = `mailto:${recipient}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
      status.textContent = 'Your email app should open with the message ready to send.';
      status.hidden = false;
    });
  }
</script>
</body>
</html>
