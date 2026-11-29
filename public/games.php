<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/database-connection.php';
require_once __DIR__ . '/../repositories/games-repository.php';
require_once __DIR__ . '/../repositories/vibe-repository.php';
require_once __DIR__ . '/../repositories/theme-repository.php';

function escapeHtml($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function getGameImageUrl($row)
{
    $image = trim((string) ($row['img'] ?? ''));

    if ($image === '' || preg_match('#^(https?:)?//#i', $image)) {
        return $image;
    }

    $fileName = basename(str_replace('\\', '/', $image));

    if ($fileName !== '' && is_file(__DIR__ . '/../assets/' . $fileName)) {
        return '../assets/' . rawurlencode($fileName);
    }

    return $image;
}

$searchQuery = isset($_GET['search']) && is_string($_GET['search']) ? trim($_GET['search']) : '';
$filterVibeId = isset($_GET['vibe']) ? (int) $_GET['vibe'] : 0;
$filterThemeId = isset($_GET['theme']) ? (int) $_GET['theme'] : 0;

$vibes = VibeRepository::getAll($connection);
$themes = ThemeRepository::getAll($connection);
$games = GamesRepository::getCatalog($connection, $searchQuery, $filterVibeId, $filterThemeId);
$gameCount = count($games);
$hasActiveFilter = $searchQuery !== '' || $filterVibeId > 0 || $filterThemeId > 0;

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = strtolower(trim((string) ($_SESSION['roles'] ?? ''))) === 'admin';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games | Nexus Board Game Cafe</title>
    <link rel="icon" href="../assets/logo-nexus-icon.png" type="image/png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
<?php readfile(__DIR__ . '/../style/games.css'); ?>
    </style>
</head>
<body>

<header class="gm-bar">
    <div class="gm-bar-inner">
        <a href="homepage.php" class="gm-brand" title="Nexus" aria-label="Nexus, ke beranda">
            <img src="../assets/logo-nexus-icon.png" alt="Nexus Board Game Cafe" class="gm-brand-logo">
            <span class="gm-brand-name">Nexus</span>
        </a>

        <nav class="gm-user" aria-label="Menu utama">
            <?php if ($isAdmin) { ?>
                <a href="../admin/index.php" class="gm-pill">Admin</a>
            <?php } ?>

            <a href="#" title="Reservasi" aria-label="Reservasi" class="gm-icon-link">
                <svg viewBox="0 0 24 24" class="gm-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                    <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                    <path d="M10 9H8"/>
                    <path d="M16 13H8"/>
                    <path d="M16 17H8"/>
                </svg>
            </a>

            <a href="homepage.php" title="Home" aria-label="Home" class="gm-icon-link">
                <svg viewBox="0 0 24 24" class="gm-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
                    <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                </svg>
            </a>

            <a href="games.php" title="Games" aria-label="Games" aria-current="page" class="gm-icon-link">
                <svg viewBox="0 0 24 24" class="gm-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="6" x2="10" y1="11" y2="11"/>
                    <line x1="8" x2="8" y1="9" y2="13"/>
                    <line x1="15" x2="15.01" y1="12" y2="12"/>
                    <line x1="18" x2="18.01" y1="10" y2="10"/>
                    <path d="M17.32 5H6.68a4 4 0 0 0-3.978 3.59c-.006.052-.01.101-.017.152C2.604 9.416 2 14.456 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.414-1.414A2 2 0 0 1 9.828 16h4.344a2 2 0 0 1 1.414.586L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.545-.604-6.584-.685-7.258-.007-.05-.011-.1-.017-.151A4 4 0 0 0 17.32 5z"/>
                </svg>
            </a>

            <?php if ($isLoggedIn) { ?>
                <a href="logout.php" class="gm-pill">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" x2="9" y1="12" y2="12"/>
                    </svg>
                    Logout
                </a>
            <?php } else { ?>
                <a href="login.php" title="Login" aria-label="Login" class="gm-icon-link">
                    <svg viewBox="0 0 24 24" class="gm-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <circle cx="12" cy="10" r="3"/>
                        <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"/>
                    </svg>
                </a>
            <?php } ?>
        </nav>
    </div>
</header>

<main class="gm-main">
    <section class="gm-title">
        <h1>Tailor Your Tabletop Experience</h1>
        <p>Every group is different. Filter our collection by age, play style, and game length to land on the ideal game for your crew.</p>
    </section>

    <form method="get" action="games.php">
        <div class="gm-search">
            <svg viewBox="0 0 24 24" class="gm-search-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/>
                <path d="m21 21-4.3-4.3"/>
            </svg>
            <input type="search" name="search" value="<?= escapeHtml($searchQuery) ?>" placeholder="Search for games" aria-label="Search for games" class="gm-search-input">
        </div>

        <div class="gm-filter">
            <h2 class="gm-filter-title">FILTER</h2>

            <div class="gm-field">
                <label for="vibe">Vibes</label>
                <select id="vibe" name="vibe" onchange="this.form.submit()" class="gm-select">
                    <option value="0">Select Vibes</option>
                    <?php foreach ($vibes as $vibe) { ?>
                        <option value="<?= (int) $vibe['id'] ?>" <?= $filterVibeId === (int) $vibe['id'] ? 'selected' : '' ?>><?= escapeHtml($vibe['name']) ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="gm-field">
                <label for="theme">Themes</label>
                <select id="theme" name="theme" onchange="this.form.submit()" class="gm-select">
                    <option value="0">Select Themes</option>
                    <?php foreach ($themes as $theme) { ?>
                        <option value="<?= (int) $theme['id'] ?>" <?= $filterThemeId === (int) $theme['id'] ? 'selected' : '' ?>><?= escapeHtml($theme['name']) ?></option>
                    <?php } ?>
                </select>
            </div>

            <a href="games.php" class="gm-reset">RESET</a>
        </div>
    </form>

    <p class="gm-count"><?= $gameCount ?> game<?= $hasActiveFilter ? ' ditemukan' : '' ?></p>

    <?php if ($gameCount === 0) { ?>
        <div class="gm-empty">
            <p><?= $hasActiveFilter ? 'Tidak ada game yang cocok dengan pencarian atau filter ini.' : 'Belum ada game di koleksi kami.' ?></p>
            <?php if ($hasActiveFilter) { ?>
                <a href="games.php">Tampilkan semua game</a>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="gm-grid">
            <?php foreach ($games as $game) { ?>
                <article class="gm-card">
                    <img src="<?= escapeHtml(getGameImageUrl($game)) ?>" alt="<?= escapeHtml($game['title']) ?>" class="gm-card-img" loading="lazy" onerror="this.style.visibility='hidden'">

                    <div class="gm-card-body">
                        <h3 class="gm-card-title"><?= escapeHtml($game['title']) ?></h3>
                        <?php if (trim((string) ($game['description'] ?? '')) !== '') { ?>
                            <p class="gm-card-desc"><?= escapeHtml($game['description']) ?></p>
                        <?php } ?>
                        <p class="gm-card-price">Rp. <?= number_format((float) ($game['price'] ?? 0), 0, ',', '.') ?></p>
                    </div>
                </article>
            <?php } ?>
        </div>
    <?php } ?>
</main>

<footer class="gm-footer">
    &copy; <?= date('Y') ?> Nexus Board Game Cafe. Connect, Play, &amp; Unwind.
</footer>

</body>
</html>