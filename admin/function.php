<?php
function escapeHtml($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function formatRupiah($value)
{
    return 'Rp ' . number_format((float) ($value ?? 0), 0, ',', '.');
}

function truncateText($text, $maxLength)
{
    $text = (string) ($text ?? '');

    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $maxLength, '...');
    }

    return strlen($text) > $maxLength ? substr($text, 0, $maxLength - 3) . '...' : $text;
}

function fetchRows($connection, $sql)
{
    try {
        $result = mysqli_query($connection, $sql);
    } catch (mysqli_sql_exception $exception) {
        die("Gagal mengambil data: " . escapeHtml($exception->getMessage()));
    }

    if (!$result) {
        die("Gagal mengambil data: " . escapeHtml(mysqli_error($connection)));
    }

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}