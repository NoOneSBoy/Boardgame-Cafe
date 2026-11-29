<?php
include_once __DIR__ . '/auth-admin.php';
include_once __DIR__ . '/database-connection.php';
include_once __DIR__ . '/function.php';

$config = [
    'title' => 'Reservation Games',
    'table' => 'reservation_games',
    'primary_key' => 'id',
    'select' => "SELECT rg.id, t.table_number, g.title AS game, rg.amount FROM reservation_games rg LEFT JOIN games g ON g.id = rg.game_id LEFT JOIN reservations r ON r.id = rg.reservation_id LEFT JOIN tables t ON t.id = r.table_id ORDER BY rg.id DESC",
    'columns' => [
        ['label' => 'No', 'key' => '_row_number'],
        ['label' => 'Meja', 'key' => 'table_number', 'prefix' => 'Meja '],
        ['label' => 'Game', 'key' => 'game', 'bold' => true],
        ['label' => 'Harga', 'key' => 'amount', 'format' => 'rupiah', 'align_right' => true, 'nowrap' => true],
    ],
    'fields' => [
        ['name' => 'reservation_id', 'label' => 'Reservasi', 'type' => 'select', 'required' => true, 'options' => "SELECT r.id, CONCAT('#', r.id, ' - ', COALESCE(u.names, ''), ' - ', r.reservation_date) AS label FROM reservations r LEFT JOIN users u ON u.id = r.user_id ORDER BY r.id DESC"],
        ['name' => 'game_id', 'label' => 'Game', 'type' => 'select', 'required' => true, 'options' => "SELECT id, title AS label FROM games ORDER BY title"],
        ['name' => 'amount', 'label' => 'Harga', 'type' => 'number', 'required' => true],
    ],
];

include __DIR__ . '/crud.php';