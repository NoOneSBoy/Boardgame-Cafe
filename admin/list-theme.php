<?php
include_once __DIR__ . '/auth-admin.php';
include_once __DIR__ . '/database-connection.php';
include_once __DIR__ . '/function.php';

$config = [
    'title' => 'Theme',
    'table' => 'theme',
    'primary_key' => 'id',
    'select' => "SELECT id, NAME AS name FROM theme ORDER BY id",
    'columns' => [
        ['label' => 'No', 'key' => '_row_number'],
        ['label' => 'Nama', 'key' => 'name', 'bold' => true],
    ],
    'fields' => [
        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
    ],
];

include __DIR__ . '/crud.php';