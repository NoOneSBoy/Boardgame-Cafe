<?php
include_once __DIR__ . '/auth-admin.php';
include_once __DIR__ . '/database-connection.php';
include_once __DIR__ . '/function.php';
include_once __DIR__ . '/menu.php';

$pageTitle = "Admin Dashboard";

$tableRowCounts = [];
foreach ($menuItems as $item) {
    try {
        $countRow = mysqli_fetch_row(mysqli_query($connection, "SELECT COUNT(*) FROM `" . $item['table'] . "`"));
        $tableRowCounts[$item['table']] = (int) $countRow[0];
    } catch (mysqli_sql_exception $exception) {
        $tableRowCounts[$item['table']] = '-';
    }
}

include __DIR__ . '/header.php';
include __DIR__ . '/sidebar.php';
?>

<h1 class="adm-title mb-8">Dashboard</h1>

<div class="adm-grid">
    <?php foreach ($menuItems as $item) { ?>
        <a href="<?= escapeHtml($item['href']) ?>" class="adm-card">
            <div>
                <p class="adm-card-label"><?= escapeHtml($item['label']) ?></p>
                <p class="adm-card-num"><?= escapeHtml($tableRowCounts[$item['table']]) ?></p>
                <p class="adm-card-link">Lihat Data</p>
            </div>
            <img src="../assets/logo-nexus.png" alt="" class="adm-card-logo">
        </a>
    <?php } ?>
</div>

<?php include __DIR__ . '/footer.php'; ?>