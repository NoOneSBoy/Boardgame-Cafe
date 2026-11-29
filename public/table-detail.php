<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Detail Meja";
include 'header.php';
include 'database-connection.php';
require_once __DIR__ . '/../repositories/games-repository.php';
require_once __DIR__ . '/../repositories/reservations-repository.php';
require_once __DIR__ . '/../repositories/tables-repository.php';

$tableId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$table = Tables::getById($connection, $tableId);

if (!$table) {
    die("Meja tidak ditemukan");
}

function resolveDetailAssetUrl($image)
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

function resolveDetailTableImageUrl($row)
{
    $tableNumber = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($row['table_number'] ?? ''));
    $matches = $tableNumber !== '' ? glob(__DIR__ . '/../assets/table-' . $tableNumber . '.*') : [];

    if ($matches) {
        return '../assets/' . rawurlencode(basename($matches[0]));
    }

    return resolveDetailAssetUrl($row['img'] ?? '');
}

$games = GamesRepository::getFeatured($connection);
$schedule = ReservationsRepository::getScheduleForTable($connection, $tableId);
$isAvailable = trim((string) ($table['status'] ?? '')) === 'Available';
?>

<div class="dt-wrap">

    <div class="dt-top">
        <a href="homepage.php" class="nx-back">&laquo; Kembali ke Beranda</a>
        <span class="dt-badge">Booking Meja <?= htmlspecialchars((string) $table['table_number'], ENT_QUOTES, 'UTF-8') ?></span>
    </div>

    <div class="dt-layout">

        <div class="dt-left">
            <div class="dt-photo-frame">
                <img src="<?= htmlspecialchars(resolveDetailTableImageUrl($table), ENT_QUOTES, 'UTF-8') ?>" alt="Meja <?= htmlspecialchars((string) $table['table_number'], ENT_QUOTES, 'UTF-8') ?>" class="dt-photo">
            </div>

            <div class="dt-divider" aria-hidden="true"></div>

            <a href="booking.php?id=<?= (int) $table['id'] ?>" class="dt-book-btn">
                Book
            </a>

            <?php if (!empty($games)) { ?>
                <div class="dt-games-box">
                    <div class="dt-games-grid">
                        <?php foreach ($games as $game) { ?>
                            <div class="dt-game-item">
                                <img src="<?= htmlspecialchars(resolveDetailAssetUrl($game['img'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $game['title'], ENT_QUOTES, 'UTF-8') ?>" class="dt-game-img" loading="lazy">
                                <p class="dt-game-title"><?= htmlspecialchars((string) $game['title'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="dt-right">
            <section class="dt-card">
                <h1 class="dt-card-title">Info Meja <?= htmlspecialchars((string) $table['table_number'], ENT_QUOTES, 'UTF-8') ?></h1>

                <div class="dt-info-list">
                    <div class="dt-info-row">
                        <span class="dt-info-label">Lokasi</span>
                        <span class="dt-info-val"><?= htmlspecialchars((string) $table['location'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="dt-info-row">
                        <span class="dt-info-label">Kapasitas</span>
                        <span class="dt-info-val"><?= (int) $table['max_capacity'] ?> orang</span>
                    </div>
                    <div class="dt-info-row">
                        <span class="dt-info-label">Status</span>
                        <span class="dt-info-val <?= $isAvailable ? 'text-nexus-ok' : 'text-nexus-bad' ?>"><?= htmlspecialchars((string) $table['status'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="dt-info-row">
                        <span class="dt-info-label">Harga</span>
                        <span class="dt-info-val">Rp <?= number_format((float) ($table['price'] ?? 0), 0, ',', '.') ?> / jam</span>
                    </div>
                </div>
            </section>

            <section class="dt-card">
                <h2 class="dt-sched-heading">Jadwal yang sudah dibooking</h2>

                <?php if (mysqli_num_rows($schedule) == 0) { ?>
                    <p class="dt-sched-empty">Belum ada booking untuk meja ini.</p>
                <?php } ?>

                <?php while ($scheduleEntry = mysqli_fetch_assoc($schedule)) { ?>
                    <p class="dt-sched-item">
                        <?= htmlspecialchars((string) $scheduleEntry['reservation_date'], ENT_QUOTES, 'UTF-8') ?>,
                        <?= htmlspecialchars(substr((string) $scheduleEntry['start_time'], 0, 5), ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars(substr((string) $scheduleEntry['end_time'], 0, 5), ENT_QUOTES, 'UTF-8') ?>
                        (<?= (int) $scheduleEntry['guest_count'] ?> orang)
                    </p>
                <?php } ?>
            </section>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
