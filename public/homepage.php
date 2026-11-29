<?php
ini_set('session.gc_maxlifetime', 2592000);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/database-connection.php';
require_once __DIR__ . '/../repositories/tables-repository.php';
require_once __DIR__ . '/../repositories/payment-methods-repository.php';

function escapeHtml($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function getTableImageUrl($row)
{
    $assetsDirectory = __DIR__ . '/../assets/';
    $tableNumber = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($row['table_number'] ?? ''));
    $matches = $tableNumber !== '' ? glob($assetsDirectory . 'table-' . $tableNumber . '.*') : [];

    if ($matches) {
        return '../assets/' . rawurlencode(basename($matches[0]));
    }

    $image = trim((string) ($row['img'] ?? ''));

    if (preg_match('#^https?://#i', $image)) {
        return $image;
    }

    $fileName = basename(str_replace('\\', '/', $image));

    if ($fileName !== '' && is_file($assetsDirectory . $fileName)) {
        return '../assets/' . rawurlencode($fileName);
    }

    return $image;
}

$filterCapacity = isset($_GET['capacity']) ? (int) $_GET['capacity'] : 0;
$filterFloor = isset($_GET['floor']) && is_string($_GET['floor']) ? trim($_GET['floor']) : '';
$filterStatus = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';

$capacities = Tables::getAllTables($connection);
$floors = Tables::getAllFloors($connection);
$tables = mysqli_fetch_all(Tables::getAllTableswithFilter($connection, $filterCapacity, $filterFloor, $filterStatus), MYSQLI_ASSOC);
$paymentMethods = PaymentMethodsRepository::getAll($connection);

$banner = '../assets/' . rawurlencode('banner-photo-1.jpeg');
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = strtolower(trim((string) ($_SESSION['roles'] ?? ''))) === 'admin';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus - Board Game Cafe</title>
    <link rel="icon" href="../assets/logo-nexus-icon.png" type="image/png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Quantico:wght@400;700&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
<?php readfile(__DIR__ . '/../style/homepage.css'); ?>
    </style>
</head>
<body>

<header class="hero">
    <img src="<?= escapeHtml($banner) ?>" alt="Nexus Board Game Cafe" class="hero-img">
    <div class="hero-overlay"></div>

    <nav class="topbar">
        <a href="homepage.php" class="logo" title="Nexus">
            <img src="../assets/logo-nexus-icon.png" alt="Nexus Board Game Cafe" class="logo-icon">
            <span class="logo-text">Nexus</span>
        </a>

        <div class="topbar-menu">
            <?php if ($isAdmin) { ?>
                <a href="../admin/index.php" class="admin-link">Admin</a>
            <?php } ?>

            <a href="#" title="Reservasi" class="icon-link">
                <svg viewBox="0 0 24 24" class="icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                    <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                    <path d="M10 9H8"/>
                    <path d="M16 13H8"/>
                    <path d="M16 17H8"/>
                </svg>
            </a>

            <a href="homepage.php" title="Home" class="icon-link">
                <svg viewBox="0 0 24 24" class="icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
                    <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                </svg>
            </a>

            <a href="games.php" title="Games" class="icon-link">
                <svg viewBox="0 0 24 24" class="icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="6" x2="10" y1="11" y2="11"/>
                    <line x1="8" x2="8" y1="9" y2="13"/>
                    <line x1="15" x2="15.01" y1="12" y2="12"/>
                    <line x1="18" x2="18.01" y1="10" y2="10"/>
                    <path d="M17.32 5H6.68a4 4 0 0 0-3.978 3.59c-.006.052-.01.101-.017.152C2.604 9.416 2 14.456 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.414-1.414A2 2 0 0 1 9.828 16h4.344a2 2 0 0 1 1.414.586L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.545-.604-6.584-.685-7.258-.007-.05-.011-.1-.017-.151A4 4 0 0 0 17.32 5z"/>
                </svg>
            </a>

            <?php if ($isLoggedIn) { ?>
                <a href="logout.php" class="logout-link">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" x2="9" y1="12" y2="12"/>
                    </svg>
                    Logout
                </a>
            <?php } else { ?>
                <a href="login.php" title="Login" aria-label="Login" class="icon-link">
                    <svg viewBox="0 0 24 24" class="icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <circle cx="12" cy="10" r="3"/>
                        <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"/>
                    </svg>
                </a>
            <?php } ?>
        </div>
    </nav>

    <div class="hero-content">
        <h1 class="hero-title">NEXUS</h1>
        <p class="hero-subtitle">Tempat Terbaik Untuk Main<br>Board Game &amp; Bersantai</p>
        <a href="#tables" class="hero-button">Reservasi Sekarang</a>
    </div>
</header>

<main id="tables" class="content">

    <form method="get" action="#tables" class="filter-panel">
        <h2 class="filter-title">FILTER</h2>

        <div class="filter-list">
            <div>
                <label for="floor" class="filter-label">Location</label>
                <select id="floor" name="floor" onchange="this.form.submit()" class="filter-select">
                    <option value="">Select Location</option>
                    <?php foreach ($floors as $floor) { ?>
                        <option value="<?= escapeHtml($floor['floor_name']) ?>" <?= $filterFloor === $floor['floor_name'] ? 'selected' : '' ?>><?= escapeHtml($floor['floor_name']) ?></option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label for="capacity" class="filter-label">Max Capacity</label>
                <select id="capacity" name="capacity" onchange="this.form.submit()" class="filter-select">
                    <option value="0">Select Capacity</option>
                    <?php foreach ($capacities as $capacity) { ?>
                        <option value="<?= escapeHtml($capacity['max_capacity']) ?>" <?= $filterCapacity == $capacity['max_capacity'] ? 'selected' : '' ?>><?= escapeHtml($capacity['max_capacity']) ?> orang</option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label for="status" class="filter-label">Status</label>
                <select id="status" name="status" onchange="this.form.submit()" class="filter-select">
                    <option value="">Select Status</option>
                    <option value="available" <?= $filterStatus === 'available' ? 'selected' : '' ?>>Available</option>
                    <option value="unavailable" <?= $filterStatus === 'unavailable' ? 'selected' : '' ?>>Not Available</option>
                </select>
            </div>
        </div>
    </form>

    <section>
        <?php if (count($tables) == 0) { ?>
            <p class="empty-message">Tidak ada meja yang cocok dengan filter.</p>
        <?php } ?>

        <div class="card-grid">
            <?php foreach ($tables as $row) {
                $isAvailable = trim((string) ($row['status'] ?? '')) === 'Available';
            ?>
                <div class="card">
                    <img src="<?= escapeHtml(getTableImageUrl($row)) ?>" alt="Meja <?= escapeHtml($row['table_number']) ?>" class="card-img">

                    <div class="card-body">
                        <div class="card-head">
                            <p class="card-name">Meja <?= escapeHtml($row['table_number']) ?></p>
                            <p class="card-capacity">Maks <?= escapeHtml($row['max_capacity']) ?> orang</p>
                        </div>

                        <p class="card-meta">
                            <?= escapeHtml(trim((string) ($row['location'] ?? ''))) ?> -
                            <span class="<?= $isAvailable ? 'status-ok' : 'status-bad' ?>"><?= $isAvailable ? 'Available' : 'Not Available' ?></span>
                        </p>

                        <div class="card-foot">
                            <p class="card-price">Rp. <?= number_format((float) ($row['price'] ?? 0), 0, ',', '.') ?></p>

                            <?php if ($isAvailable) { ?>
                                <a href="table-detail.php?id=<?= (int) $row['id'] ?>" class="btn-view">Lihat</a>
                            <?php } else { ?>
                                <span class="btn-view-off">Lihat</span>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-links">
            <div class="footer-col">
                <p>Layanan Pelanggan</p>
                <p>Bantuan &amp; FAQ</p>
                <p>Cara Pemesanan</p>
            </div>
            <div class="footer-col">
                <p>Metode Pembayaran</p>
                <p>Pengembalian &amp; Refund</p>
                <p>Hubungi Kami</p>
            </div>
        </div>

        <?php if ($paymentMethods) { ?>
            <div class="pay-box">
                <p class="pay-title">Pembayaran</p>
                <div class="pay-grid">
                    <?php foreach ($paymentMethods as $paymentMethod) { ?>
                        <div class="pay-item">
                            <img src="<?= escapeHtml($paymentMethod['img']) ?>" alt="<?= escapeHtml($paymentMethod['name']) ?>" title="<?= escapeHtml($paymentMethod['name']) ?>" class="pay-logo" onerror="this.replaceWith(document.createTextNode(this.alt))">
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>
</footer>

</body>
</html>