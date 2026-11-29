<?php
include_once __DIR__ . '/auth-admin.php';
include_once __DIR__ . '/database-connection.php';
include_once __DIR__ . '/function.php';

$config = [
    'title' => 'Users',
    'table' => 'users',
    'primary_key' => 'id',
    'select' => "SELECT id, names, email, roles FROM users ORDER BY id",
    'columns' => [
        ['label' => 'No', 'key' => '_row_number'],
        ['label' => 'Nama', 'key' => 'names', 'bold' => true],
        ['label' => 'Email', 'key' => 'email'],
        ['label' => 'Role', 'key' => 'roles'],
    ],
    'fields' => [
        ['name' => 'names', 'label' => 'Nama', 'type' => 'text', 'required' => true],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
        ['name' => 'passwords', 'label' => 'Password', 'type' => 'password'],
        ['name' => 'roles', 'label' => 'Role', 'type' => 'select', 'required' => true, 'options' => ['user' => 'user', 'admin' => 'admin']],
    ],
];

include __DIR__ . '/crud.php';