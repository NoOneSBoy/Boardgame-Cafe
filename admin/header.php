<?php
require_once __DIR__ . '/function.php';
$adminName = $_SESSION['names'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapeHtml($pageTitle ?? 'Admin Panel') ?> | Nexus Board Game Cafe</title>
    <link rel="icon" href="../assets/logo-nexus-icon.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        <?php readfile(__DIR__ . '/../style/admin.css'); ?>
    </style>
</head>
<body>

<header class="adm-bar">
    <div class="adm-bar-left">
        <button type="button" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="adm-menu-btn" aria-label="Buka menu">Menu</button>
        <a href="index.php" class="adm-logo" aria-label="Nexus Board Game Cafe, ke dashboard">
            <img src="../assets/logo-nexus-icon.png" alt="Nexus Boardgame Cafe" class="adm-logo-icon">
            <span class="adm-logo-text">Nexus</span>
        </a>
    </div>

    <div class="adm-bar-right">
        <a href="../public/homepage.php" class="adm-bar-link">Ke website</a>
        <span class="adm-bar-user"><?= escapeHtml($adminName) ?></span>
        <a href="logout.php" class="adm-logout">Logout</a>
    </div>
</header>