<?php
include_once __DIR__ . '/auth-admin.php';
include_once __DIR__ . '/database-connection.php';
include_once __DIR__ . '/function.php';

$config = [
    'title' => 'Payments',
    'table' => 'payments',
    'primary_key' => 'id',
    'select' => "SELECT p.id, p.reservation_id, pm.name AS payment_method_name, p.amount, p.transaction_proof FROM payments p LEFT JOIN payment_method pm ON pm.id = p.payment_method_id ORDER BY p.id DESC",
    'columns' => [
        ['label' => 'No', 'key' => '_row_number'],
        ['label' => 'Metode', 'key' => 'payment_method_name', 'bold' => true],
        ['label' => 'Jumlah', 'key' => 'amount', 'format' => 'rupiah', 'align_right' => true, 'nowrap' => true],
        ['label' => 'Bukti Transaksi', 'key' => 'transaction_proof'],
    ],
    'fields' => [
        ['name' => 'reservation_id', 'label' => 'Reservasi', 'type' => 'select', 'required' => true, 'options' => "SELECT r.id, CONCAT('#', r.id, ' - ', COALESCE(u.names, ''), ' - ', r.reservation_date) AS label FROM reservations r LEFT JOIN users u ON u.id = r.user_id ORDER BY r.id DESC"],
        ['name' => 'payment_method_id', 'label' => 'Metode Pembayaran', 'type' => 'select', 'required' => true, 'options' => "SELECT id, name AS label FROM payment_method ORDER BY id"],
        ['name' => 'amount', 'label' => 'Jumlah', 'type' => 'number', 'required' => true],
        ['name' => 'transaction_proof', 'label' => 'Bukti Transaksi', 'type' => 'text'],
    ],
];

include __DIR__ . '/crud.php';