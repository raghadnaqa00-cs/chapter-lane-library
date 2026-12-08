<?php
require_once __DIR__ . '/helpers.php';
$current = basename($_SERVER['PHP_SELF']);
$links = ['index.php'=>'Home', 'collection.php'=>'Collection', 'reading.php'=>'Reading room', 'events.php'=>'Events', 'visit.php'=>'Visit', 'feedback.php'=>'Feedback'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($title) ?> | Chapter Lane</title>
    <link rel="icon" type="image/svg+xml" href="assets/logo.svg">
    <link rel="stylesheet" href="assets/css/main.css">
    <?php if ($current === 'index.php'): ?>
    <style>.hero-note { letter-spacing: 2px; text-transform: uppercase; font-size: 12px; color: #f6c873; }</style>
    <?php endif; ?>
    <script src="assets/js/main.js" defer></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="masthead">
    <div class="topbar wrap">
        <a class="wordmark" href="index.php"><img src="assets/logo.svg" alt="Chapter Lane logo"> <span>chapter<span class="brand-accent">lane.</span><small>THE PUBLIC LIBRARY</small></span></a>
        <button type="button" id="menu-button" aria-controls="nav-links" aria-expanded="false">Menu ☰</button>
        <nav id="nav-links" aria-label="Main navigation">
            <?php foreach ($links as $url => $label): ?>
                <a href="<?= $url ?>" <?= $current === $url ? 'aria-current="page"' : '' ?>><?= h($label) ?></a>
            <?php endforeach; ?>
            <a class="staff-link" href="dashboard.php" <?= $current === 'dashboard.php' ? 'aria-current="page"' : '' ?>>Dashboard</a>
        </nav>
    </div>
</header>
<main id="main">
