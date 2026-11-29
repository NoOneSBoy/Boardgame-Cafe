<?php
include_once 'auth.php';
include_once 'database-connection.php';
require_once __DIR__ . '/../repositories/reservations-repository.php';

$reservationId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$reservation = null;
if ($reservationId > 0 && isset($_SESSION['user_id'])) {
    try {
        $reservation = ReservationsRepository::findForPayment($connection, $reservationId, (int) $_SESSION['user_id']);
    } catch (Throwable $exception) {
        $reservation = null;
    }
}

$pageTitle = "Pembayaran Berhasil";
include 'header.php';
?>

<div class="sc-wrap">

    <div class="sc-badge" aria-hidden="true">
        <div class="sc-badge-inner">
            <svg viewBox="0 0 24 24" class="sc-check-icon" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>
    </div>

    <h1 class="sc-title">Pembayaran berhasil</h1>

    <section class="sc-card">
        <?php if ($reservation) { ?>
            <p class="sc-total-label">Total Transaksi</p>
            <p class="sc-total-amount">Rp<?= number_format((float) ($reservation['total'] ?? 0), 0, ',', '.') ?></p>
        <?php } else { ?>
            <p class="sc-total-label">Status Transaksi</p>
            <p class="sc-total-amount">Lunas</p>
        <?php } ?>

        <div class="sc-detail-box">
            <p class="sc-detail-title">Nexus Gamecenter</p>
            <p class="sc-detail-sub">Terima kasih sudah booking, <?= htmlspecialchars((string) ($_SESSION['names'] ?? ''), ENT_QUOTES, 'UTF-8') ?>.</p>
            <?php if ($reservation) { ?>
                <p class="sc-detail-sub">
                    Meja <?= htmlspecialchars((string) $reservation['table_number'], ENT_QUOTES, 'UTF-8') ?>
                    &middot; <?= htmlspecialchars((string) $reservation['reservation_date'], ENT_QUOTES, 'UTF-8') ?>
                    &middot; <?= htmlspecialchars(substr((string) $reservation['start_time'], 0, 5), ENT_QUOTES, 'UTF-8') ?>&ndash;<?= htmlspecialchars(substr((string) $reservation['end_time'], 0, 5), ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php } ?>
        </div>

        <a href="homepage.php" class="sc-btn">
            Kembali Ke Halaman Utama
        </a>
    </section>

</div>

<?php include 'footer.php'; ?>
