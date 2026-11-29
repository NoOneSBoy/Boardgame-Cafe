<?php
include_once __DIR__ . '/auth-admin.php';
include_once __DIR__ . '/database-connection.php';
include_once __DIR__ . '/function.php';

$config = [
    'title' => 'Reservations',
    'table' => 'reservations',
    'primary_key' => 'id',
    'can_create' => false,
    'can_edit' => false,
    'select' => "SELECT r.id, u.names AS user_name, t.table_number, r.reservation_date, r.start_time, r.end_time, r.guest_count, r.total, r.created_at FROM reservations r LEFT JOIN users u ON u.id = r.user_id LEFT JOIN tables t ON t.id = r.table_id {search} ORDER BY r.id DESC",
    'search' => [
        "u.names",
        "CONCAT('Meja ', t.table_number)",
        "r.reservation_date",
        "CONCAT(SUBSTRING(r.start_time, 1, 5), ' - ', SUBSTRING(r.end_time, 1, 5))",
        "CONCAT(r.guest_count, ' orang')",
        "r.total",
        "REPLACE(FORMAT(r.total, 0), ',', '.')",
        "r.created_at",
    ],
    'search_hint' => 'Cari user, meja, tanggal, waktu, tamu, atau total',
    'columns' => [
        ['label' => 'No', 'key' => '_row_number'],
        ['label' => 'User', 'key' => 'user_name', 'bold' => true],
        ['label' => 'Meja', 'key' => 'table_number', 'prefix' => 'Meja '],
        ['label' => 'Tanggal', 'key' => 'reservation_date', 'nowrap' => true],
        ['label' => 'Waktu', 'nowrap' => true, 'render' => function ($row) {
            return escapeHtml(substr((string) ($row['start_time'] ?? ''), 0, 5) . ' - ' . substr((string) ($row['end_time'] ?? ''), 0, 5));
        }],
        ['label' => 'Tamu', 'key' => 'guest_count', 'suffix' => ' orang'],
        ['label' => 'Total', 'key' => 'total', 'format' => 'rupiah', 'align_right' => true, 'nowrap' => true],
        ['label' => 'Dibuat', 'key' => 'created_at', 'nowrap' => true],
    ],
    'children' => [
        ['reservation_games', 'reservation_id'],
        ['payments', 'reservation_id'],
    ],
];

include __DIR__ . '/crud.php';