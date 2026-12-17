<?php require_once __DIR__ . '/data.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? $site['name']) ?> | <?= $site['name'] ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDesc ?? 'Experienced advocates providing trusted legal services. Demo website.') ?>">
<meta name="keywords" content="law firm, legal services, advocates, consultation, litigation">
<meta name="author" content="<?= htmlspecialchars($site['name']) ?>">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#0f172a">

<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= htmlspecialchars($site['name']) ?>">
<meta property="og:title" content="<?= htmlspecialchars(($pageTitle ?? $site['name']) . ' | ' . $site['name']) ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDesc ?? 'Experienced advocates providing trusted legal services. Demo website.') ?>">

<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="<?= htmlspecialchars(($pageTitle ?? $site['name']) . ' | ' . $site['name']) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($pageDesc ?? 'Experienced advocates providing trusted legal services. Demo website.') ?>">

<link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
<link rel="shortcut icon" href="assets/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="demo-bar">Demo website for illustration purposes only. All names and details are fictitious.</div>
<div class="topbar">
  <div class="container">
    <span>&#9742; <?= $site['phone'] ?></span>
    <span>&#9993; <?= $site['email'] ?></span>
    <span class="hide-sm">&#128339; <?= $site['hours'] ?></span>
  </div>
</div>
<header class="header">
  <div class="container nav-wrap">
    <a href="index.php" class="logo"><span>&#9878;</span> <?= $site['name'] ?><small><?= $site['tagline'] ?></small></a>
    <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false">&#9776;</button>
    <nav class="nav" id="nav">
      <a href="index.php"<?= active('index.php') ?>>Home</a>
      <a href="about.php"<?= active('about.php') ?>>About</a>
      <a href="practice-areas.php"<?= active('practice-areas.php') ?>>Practice Areas</a>
      <a href="team.php"<?= active('team.php') ?>>Our Team</a>
      <a href="blog.php"<?= active('blog.php') ?>>Legal Insights</a>
      <a href="contact.php" class="btn btn-gold">Book Consultation</a>
    </nav>
  </div>
</header>
<main>
