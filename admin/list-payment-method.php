<?php
include_once __DIR__ . '/auth-admin.php';
include_once __DIR__ . '/database-connection.php';
include_once __DIR__ . '/function.php';

$config = [
    'title' => 'Payment Method',
    'table' => 'payment_method',
    'primary_key' => 'id',
    'select' => "SELECT * FROM payment_method ORDER BY id",
    'columns' => [
        ['label' => 'No', 'key' => '_row_number'],
        ['label' => 'Nama', 'key' => 'name', 'bold' => true],
        ['label' => 'Gambar', 'key' => 'img', 'format' => 'logo'],
    ],
    'fields' => [
        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
        ['name' => 'img', 'label' => 'Gambar (path/URL)', 'type' => 'text'],
    ],
];

include __DIR__ . '/crud.php';