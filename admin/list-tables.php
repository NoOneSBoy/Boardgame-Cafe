<?php
include_once __DIR__ . '/auth-admin.php';
include_once __DIR__ . '/database-connection.php';
include_once __DIR__ . '/function.php';

$config = [
    'title' => 'Tables',
    'table' => 'tables',
    'primary_key' => 'id',
    'select' => "SELECT * FROM tables ORDER BY id",
    'columns' => [
        ['label' => 'No', 'key' => '_row_number'],
        ['label' => 'No Meja', 'key' => 'table_number', 'bold' => true],
        ['label' => 'Lokasi', 'key' => 'location'],
        ['label' => 'Kapasitas', 'key' => 'max_capacity', 'suffix' => ' orang'],
        ['label' => 'Harga', 'key' => 'price', 'format' => 'rupiah', 'align_right' => true, 'nowrap' => true],
        ['label' => 'Status', 'key' => 'status'],
        ['label' => 'Gambar', 'key' => 'img', 'format' => 'image'],
    ],
    'fields' => [
        ['name' => 'table_number', 'label' => 'No Meja', 'type' => 'text', 'required' => true],
        ['name' => 'location', 'label' => 'Lokasi', 'type' => 'text', 'required' => true],
        ['name' => 'max_capacity', 'label' => 'Kapasitas', 'type' => 'number', 'required' => true],
        ['name' => 'price', 'label' => 'Harga', 'type' => 'number', 'required' => true],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['Available' => 'Available', 'Unavailable' => 'Unavailable']],
        ['name' => 'img', 'label' => 'Gambar (path/URL)', 'type' => 'text'],
    ],
];

include __DIR__ . '/crud.php';