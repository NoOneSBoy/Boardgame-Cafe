<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Nexus') ?> | Nexus Board Game Cafe</title>
    <link rel="icon" href="../assets/logo-nexus-icon.png" type="image/png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
<?php readfile(__DIR__ . '/../style/nexus-pages.css'); ?>
    </style>
</head>
<body>

<header class="nx-bar">
    <div class="nx-bar-inner">
        <a href="homepage.php" class="nx-brand" title="Nexus" aria-label="Nexus, ke beranda">
            <img src="../assets/logo-nexus-icon.png" alt="Nexus Board Game Cafe" class="nx-brand-logo">
            <span class="nx-brand-name">Nexus</span>
        </a>

        <nav class="nx-nav" aria-label="Menu utama">
            <?php if (strtolower(trim((string) ($_SESSION['roles'] ?? ''))) === 'admin') { ?>
                <a href="../admin/index.php" class="nx-pill">Admin</a>
            <?php } ?>

            <a href="#" title="Reservasi" aria-label="Reservasi" class="nx-icon-link">
                <svg viewBox="0 0 24 24" class="nx-nav-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                    <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                    <path d="M10 9H8"/>
                    <path d="M16 13H8"/>
                    <path d="M16 17H8"/>
                </svg>
            </a>

            <a href="homepage.php" title="Home" aria-label="Home" class="nx-icon-link">
                <svg viewBox="0 0 24 24" class="nx-nav-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
                    <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                </svg>
            </a>

            <a href="games.php" title="Games" aria-label="Games" class="nx-icon-link">
                <svg viewBox="0 0 24 24" class="nx-nav-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="6" x2="10" y1="11" y2="11"/>
                    <line x1="8" x2="8" y1="9" y2="13"/>
                    <line x1="15" x2="15.01" y1="12" y2="12"/>
                    <line x1="18" x2="18.01" y1="10" y2="10"/>
                    <path d="M17.32 5H6.68a4 4 0 0 0-3.978 3.59c-.006.052-.01.101-.017.152C2.604 9.416 2 14.456 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.414-1.414A2 2 0 0 1 9.828 16h4.344a2 2 0 0 1 1.414.586L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.545-.604-6.584-.685-7.258-.007-.05-.011-.1-.017-.151A4 4 0 0 0 17.32 5z"/>
                </svg>
            </a>

            <?php if (isset($_SESSION['user_id'])) { ?>
                <a href="logout.php" class="nx-pill">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" x2="9" y1="12" y2="12"/>
                    </svg>
                    Logout
                </a>
            <?php } else { ?>
                <a href="login.php" title="Login" aria-label="Login" class="nx-icon-link">
                    <svg viewBox="0 0 24 24" class="nx-nav-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <circle cx="12" cy="10" r="3"/>
                        <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"/>
                    </svg>
                </a>
            <?php } ?>
        </nav>
    </div>
</header>

<main class="flex-1">
