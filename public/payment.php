<?php
include_once __DIR__ . '/auth.php';
include_once __DIR__ . '/database-connection.php';
require_once __DIR__ . '/../actions/payment.php';

function escapeHtml($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function formatRupiah($value)
{
    return number_format((float) ($value ?? 0), 0, ',', '.');
}

function getAssetImageUrl($image)
{
    $image = trim((string) ($image ?? ''));

    if ($image === '' || preg_match('#^(https?:)?//#i', $image)) {
        return $image;
    }

    $fileName = basename(str_replace('\\', '/', $image));

    if ($fileName !== '' && is_file(__DIR__ . '/../assets/' . $fileName)) {
        return '../assets/' . rawurlencode($fileName);
    }

    return $image;
}

function getReservationTableImageUrl($row)
{
    $tableNumber = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($row['table_number'] ?? ''));
    $matches = $tableNumber !== '' ? glob(__DIR__ . '/../assets/table-' . $tableNumber . '.*') : [];

    if ($matches) {
        return '../assets/' . rawurlencode(basename($matches[0]));
    }

    return getAssetImageUrl($row['img'] ?? '');
}

function formatIndonesianDate($date)
{
    $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $timestamp = strtotime((string) $date);

    return $timestamp ? date('j', $timestamp) . ' ' . $months[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp) : (string) $date;
}

$groupOrder = ['E-Wallet', 'E-Banking', 'Bayar di Tempat', 'Lainnya'];
$groupKeywords = [
    'E-Wallet' => ['dana', 'ovo', 'gopay', 'go-pay', 'shopee', 'linkaja', 'link aja', 'isaku'],
    'E-Banking' => ['bca', 'bri', 'bni', 'mandiri', 'seabank', 'sea bank', 'bank', 'cimb', 'permata', 'btn'],
    'Bayar di Tempat' => ['alfamart', 'indomaret', 'cash', 'tunai', 'kasir', 'gerai', 'cod', 'tempat'],
];
$legacyGroupMap = ['E-Wallet' => 'E-Wallet', 'Transfer Bank' => 'E-Banking', 'Gerai & Bayar di Tempat' => 'Bayar di Tempat'];

$groupedPaymentMethods = array_fill_keys($groupOrder, []);
foreach ($paymentMethods as $paymentMethod) {
    $methodName = strtolower((string) $paymentMethod['name']);
    $targetGroup = null;

    foreach ($groupKeywords as $groupTitle => $keywords) {
        foreach ($keywords as $keyword) {
            if (strpos($methodName, $keyword) !== false) {
                $targetGroup = $groupTitle;
                break 2;
            }
        }
    }

    if ($targetGroup === null) {
        foreach ($paymentMethodGroups as $legacyGroupTitle => $methodIds) {
            if (in_array((int) $paymentMethod['id'], $methodIds, true)) {
                $targetGroup = $legacyGroupMap[$legacyGroupTitle] ?? 'Lainnya';
                break;
            }
        }
    }

    $groupedPaymentMethods[$targetGroup ?? 'Lainnya'][] = $paymentMethod;
}

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = strtolower(trim((string) ($_SESSION['roles'] ?? ''))) === 'admin';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment | Nexus Board Game Cafe</title>
    <link rel="icon" href="../assets/logo-nexus-icon.png" type="image/png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
<?php readfile(__DIR__ . '/../style/payment.css'); ?>
    </style>
</head>
<body>

<header class="pay-bar">
    <div class="pay-bar-inner">
        <a href="homepage.php" class="pay-brand" title="Nexus" aria-label="Nexus, ke beranda">
            <img src="../assets/logo-nexus-icon.png" alt="Nexus Boardgame Cafe" class="pay-brand-logo">
            <span class="pay-brand-name">Nexus</span>
        </a>

        <nav class="pay-nav" aria-label="Menu utama">
            <?php if ($isAdmin) { ?>
                <a href="../admin/index.php" class="pay-pill">Admin</a>
            <?php } ?>

            <a href="#" title="Reservasi" aria-label="Reservasi">
                <svg viewBox="0 0 24 24" class="pay-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                    <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                    <path d="M10 9H8"/>
                    <path d="M16 13H8"/>
                    <path d="M16 17H8"/>
                </svg>
            </a>

            <a href="homepage.php" title="Home" aria-label="Home">
                <svg viewBox="0 0 24 24" class="pay-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
                    <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                </svg>
            </a>

            <a href="games.php" title="Games" aria-label="Games">
                <svg viewBox="0 0 24 24" class="pay-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="6" x2="10" y1="11" y2="11"/>
                    <line x1="8" x2="8" y1="9" y2="13"/>
                    <line x1="15" x2="15.01" y1="12" y2="12"/>
                    <line x1="18" x2="18.01" y1="10" y2="10"/>
                    <path d="M17.32 5H6.68a4 4 0 0 0-3.978 3.59c-.006.052-.01.101-.017.152C2.604 9.416 2 14.456 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.414-1.414A2 2 0 0 1 9.828 16h4.344a2 2 0 0 1 1.414.586L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.545-.604-6.584-.685-7.258-.007-.05-.011-.1-.017-.151A4 4 0 0 0 17.32 5z"/>
                </svg>
            </a>

            <?php if ($isLoggedIn) { ?>
                <a href="logout.php" class="pay-pill">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" x2="9" y1="12" y2="12"/>
                    </svg>
                    Logout
                </a>
            <?php } else { ?>
                <a href="login.php" title="Login" aria-label="Login">
                    <svg viewBox="0 0 24 24" class="pay-icon" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <circle cx="12" cy="10" r="3"/>
                        <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"/>
                    </svg>
                </a>
            <?php } ?>
        </nav>
    </div>
</header>

<main class="pay-main">

    <?php if (isset($_GET['success'])) { ?>
        <p class="pay-alert pay-alert-ok" role="status">Booking berhasil. Pilih metode pembayaran untuk menyelesaikan pesanan.</p>
    <?php } ?>

    <?php if ($error != "") { ?>
        <p class="pay-alert pay-alert-err" role="alert"><?= escapeHtml($error) ?></p>
    <?php } ?>

    <div class="pay-layout">

        <section class="pay-card" aria-labelledby="order-details-title">
            <div class="pay-card-head">
                <h1 id="order-details-title" class="pay-card-title">Rincian Pesanan</h1>
                <p class="pay-card-meta">
                    <?= escapeHtml($reservation['names']) ?> &middot; <?= escapeHtml(formatIndonesianDate($reservation['reservation_date'])) ?> &middot; <?= escapeHtml(substr($reservation['start_time'], 0, 5)) ?>&ndash;<?= escapeHtml(substr($reservation['end_time'], 0, 5)) ?>
                </p>
            </div>

            <div class="pay-section">
                <p class="pay-label">Pilihan Meja</p>
                <div class="pay-item">
                    <img src="<?= escapeHtml(getReservationTableImageUrl($reservation)) ?>" alt="Meja <?= escapeHtml($reservation['table_number']) ?>" class="pay-thumb-table" onerror="this.style.visibility='hidden'">
                    <div class="pay-item-info">
                        <p class="pay-item-name">Meja <?= escapeHtml($reservation['table_number']) ?></p>
                        <p class="pay-item-sub">
                            <?= escapeHtml(trim((string) ($reservation['location'] ?? ''))) ?>
                            <?= !empty($reservation['max_capacity']) ? '&middot; Kapasitas ' . escapeHtml($reservation['max_capacity']) . ' orang' : '' ?>
                        </p>
                    </div>
                    <p class="pay-item-price">Rp <?= formatRupiah($reservation['price']) ?><small>per jam</small></p>
                </div>
            </div>

            <div class="pay-section">
                <p class="pay-label">Permainan yang Dipilih</p>

                <?php if (count($games) == 0) { ?>
                    <p class="pay-empty">Tidak ada games tambahan</p>
                <?php } ?>

                <?php foreach ($games as $game) {
                    $subtitleParts = [];

                    if (trim((string) ($game['vibe'] ?? '')) !== '') {
                        $subtitleParts[] = $game['vibe'];
                    }

                    if (!empty($game['min_player']) && !empty($game['max_player'])) {
                        $subtitleParts[] = ((int) $game['min_player'] === (int) $game['max_player'])
                            ? $game['min_player'] . ' pemain'
                            : $game['min_player'] . '–' . $game['max_player'] . ' pemain';
                    }
                ?>
                    <div class="pay-item">
                        <img src="<?= escapeHtml(getAssetImageUrl($game['img'])) ?>" alt="" class="pay-thumb-game" onerror="this.style.visibility='hidden'">
                        <div class="pay-item-info">
                            <p class="pay-item-name"><?= escapeHtml($game['title']) ?></p>
                            <?php if ($subtitleParts) { ?>
                                <p class="pay-item-sub"><?= escapeHtml(implode(' · ', $subtitleParts)) ?></p>
                            <?php } ?>
                        </div>
                        <p class="pay-item-price">Rp <?= formatRupiah($game['amount']) ?></p>
                    </div>
                <?php } ?>
            </div>

            <div class="pay-section">
                <div class="pay-subtotal">
                    <span>Subtotal</span>
                    <span>Rp <?= formatRupiah($reservation['total']) ?></span>
                </div>
            </div>
        </section>

        <form method="post" class="pay-side">
            <div class="pay-methods">
                <h2 class="pay-methods-title">Metode Pembayaran</h2>

                <?php foreach ($groupedPaymentMethods as $groupTitle => $methods) {
                    if (!$methods) {
                        continue;
                    }
                ?>
                    <fieldset class="pay-group">
                        <legend class="pay-group-title"><?= escapeHtml($groupTitle) ?></legend>

                        <div class="pay-method-grid">
                            <?php foreach ($methods as $paymentMethod) { ?>
                                <label class="pay-method">
                                    <input type="radio" name="payment_method_id" value="<?= (int) $paymentMethod['id'] ?>" class="pay-method-input" required <?= (int) ($_POST['payment_method_id'] ?? 0) === (int) $paymentMethod['id'] ? 'checked' : '' ?>>
                                    <span class="pay-dot" aria-hidden="true"></span>
                                    <img src="<?= escapeHtml(getAssetImageUrl($paymentMethod['img'])) ?>" alt="<?= escapeHtml($paymentMethod['name']) ?>" title="<?= escapeHtml($paymentMethod['name']) ?>" class="pay-logo" onerror="var fallbackLabel=document.createElement('span');fallbackLabel.className='pay-logo-text';fallbackLabel.textContent=this.alt;this.replaceWith(fallbackLabel)">
                                </label>
                            <?php } ?>
                        </div>
                    </fieldset>
                <?php } ?>
            </div>

            <button type="submit" class="pay-submit">Bayar</button>
        </form>

    </div>
</main>

<footer class="pay-footer">
    &copy; <?= date('Y') ?> Nexus Board Game Cafe. Terhubung, Bermain, dan Bersantai.
</footer>

</body>
</html>