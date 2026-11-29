<?php
include_once __DIR__ . '/function.php';
include_once __DIR__ . '/menu.php';
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<aside id="sidebar" class="adm-side">
    <div class="adm-side-inner">
        <ul class="adm-nav">
            <li>
                <a href="index.php" class="adm-nav-link <?= $currentPage === 'index.php' ? 'adm-nav-link-active' : '' ?>" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Dashboard</a>
            </li>

            <?php foreach ($menuItems as $item) {
                $isActive = $item['href'] === $currentPage;
            ?>
                <li>
                    <a href="<?= escapeHtml($item['href']) ?>" class="adm-nav-link <?= $isActive ? 'adm-nav-link-active' : '' ?>" <?= $isActive ? 'aria-current="page"' : '' ?>><?= escapeHtml($item['label']) ?></a>
                </li>
            <?php } ?>
        </ul>
    </div>
</aside>

<main class="adm-main">
    <div class="adm-content">