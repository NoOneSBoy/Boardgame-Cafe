<?php
ob_start();
include_once 'auth.php';

$pageTitle = "Booking";
include_once 'header.php';
include_once 'database-connection.php';
require_once __DIR__ . '/../actions/booking.php';

function resolveBookingAssetUrl($image)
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
?>

<div class="bk-wrap">

    <a href="table-detail.php?id=<?= (int) $table['id'] ?>" class="nx-back">&laquo; Kembali ke Detail Meja</a>

    <?php if ($message != "") { ?>
        <p class="bk-alert" role="alert"><?= htmlspecialchars((string) $message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php } ?>

    <form method="post" class="bk-layout">

        <div class="bk-left">
            <h2 class="bk-heading">Games tambahan</h2>

            <div class="bk-filter-bar">
                <div>
                    <label for="filter-theme" class="bk-filter-label">Theme</label>
                    <select id="filter-theme" class="bk-select">
                        <option value="">Semua</option>
                        <?php foreach ($themes as $theme) { ?>
                            <option value="<?= (int) $theme['id'] ?>"><?= htmlspecialchars((string) $theme['name'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label for="filter-vibe" class="bk-filter-label">Vibe</label>
                    <select id="filter-vibe" class="bk-select">
                        <option value="">Semua</option>
                        <?php foreach ($vibes as $vibe) { ?>
                            <option value="<?= (int) $vibe['id'] ?>"><?= htmlspecialchars((string) $vibe['name'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php } ?>
                    </select>
                </div>

                <button type="button" id="reset-filter" class="bk-reset-btn">Reset</button>
            </div>

            <p id="game-info" class="bk-count"><?= count($games) ?> games ditampilkan</p>

            <p id="game-empty" class="bk-empty" style="display:none">Tidak ada games yang cocok dengan filter.</p>

            <div class="bk-grid">
                <?php foreach ($games as $game) { ?>
                    <label class="game-card bk-game-card" data-theme="<?= (int) $game['theme_id'] ?>" data-vibe="<?= (int) $game['vibe_id'] ?>">
                        <div class="bk-game-thumb-wrap">
                            <img src="<?= htmlspecialchars(resolveBookingAssetUrl($game['img'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $game['title'], ENT_QUOTES, 'UTF-8') ?>" class="bk-game-img" loading="lazy">
                            <input type="checkbox" name="games[]" value="<?= (int) $game['id'] ?>" class="bk-game-check" <?= in_array($game['id'], $_POST['games'] ?? []) ? 'checked' : '' ?>>
                        </div>
                        <p class="bk-game-title"><?= htmlspecialchars((string) $game['title'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="bk-game-meta"><?= htmlspecialchars((string) ($game['theme'] ?? ''), ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars((string) ($game['vibe'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="bk-game-price">Rp <?= number_format((float) $game['price'], 0, ',', '.') ?></p>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="bk-right">
            <h1 class="bk-table-title">Meja <?= htmlspecialchars((string) $table['table_number'], ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="bk-table-meta">
                <p>Harga: Rp <?= number_format((float) $table['price'], 0, ',', '.') ?> / jam</p>
                <p>Kapasitas: <?= (int) $table['max_capacity'] ?> orang</p>
            </div>

            <label for="reservation_date" class="bk-field-label">Tanggal</label>
            <input type="date" id="reservation_date" name="reservation_date" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars((string) ($_POST['reservation_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required class="bk-input">

            <label for="start_time" class="bk-field-label">Start time</label>
            <select id="start_time" name="start_time" class="bk-input">
                <?php for ($hour = 9; $hour <= 19; $hour++) { ?>
                    <option value="<?= $hour ?>" <?= (($_POST['start_time'] ?? 9) == $hour) ? 'selected' : '' ?>><?= sprintf("%02d:00", $hour) ?></option>
                <?php } ?>
            </select>

            <label for="end_time" class="bk-field-label">Until</label>
            <select id="end_time" name="end_time" class="bk-input">
                <?php for ($hour = 10; $hour <= 20; $hour++) { ?>
                    <option value="<?= $hour ?>" <?= (($_POST['end_time'] ?? 10) == $hour) ? 'selected' : '' ?>><?= sprintf("%02d:00", $hour) ?></option>
                <?php } ?>
            </select>

            <label for="guest_count" class="bk-field-label">Jumlah tamu</label>
            <input type="number" id="guest_count" name="guest_count" min="1" max="<?= (int) $table['max_capacity'] ?>" value="<?= htmlspecialchars((string) ($_POST['guest_count'] ?? 1), ENT_QUOTES, 'UTF-8') ?>" required class="bk-input">

            <button type="submit" class="bk-submit">Booking</button>
        </div>

    </form>
</div>

<script>
    const themeFilter = document.getElementById('filter-theme');
    const vibeFilter = document.getElementById('filter-vibe');
    const resetButton = document.getElementById('reset-filter');
    const gameInfo = document.getElementById('game-info');
    const gameEmptyMessage = document.getElementById('game-empty');
    const gameCards = document.querySelectorAll('.game-card');

    function applyFilters() {
        let visibleCount = 0;

        gameCards.forEach(function (card) {
            const matchesTheme = themeFilter.value === '' || card.dataset.theme === themeFilter.value;
            const matchesVibe = vibeFilter.value === '' || card.dataset.vibe === vibeFilter.value;
            const matches = matchesTheme && matchesVibe;

            card.style.display = matches ? '' : 'none';
            if (matches) {
                visibleCount++;
            }
        });

        gameInfo.textContent = visibleCount + ' games ditampilkan';
        gameEmptyMessage.style.display = visibleCount === 0 ? '' : 'none';
    }

    themeFilter.addEventListener('change', applyFilters);
    vibeFilter.addEventListener('change', applyFilters);

    resetButton.addEventListener('click', function () {
        themeFilter.value = '';
        vibeFilter.value = '';
        applyFilters();
    });
</script>

<?php include_once 'footer.php'; ?>
