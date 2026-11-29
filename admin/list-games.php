<?php
include_once __DIR__ . '/auth-admin.php';
include_once __DIR__ . '/database-connection.php';
include_once __DIR__ . '/function.php';
$config = [
    'title' => 'Games',
    'table' => 'games',
    'primary_key' => 'id',
    'select' => "SELECT g.*, t.NAME AS theme_name, v.NAME AS vibe_name FROM games g LEFT JOIN theme t ON t.id = g.theme_id LEFT JOIN vibes v ON v.id = g.vibe_id ORDER BY g.id",
    'columns' => [
        ['label' => 'No', 'key' => '_row_number'],
        ['label' => 'Judul', 'key' => 'title', 'bold' => true],
        ['label' => 'Theme', 'key' => 'theme_name'],
        ['label' => 'Vibe', 'key' => 'vibe_name'],
        ['label' => 'Pemain', 'nowrap' => true, 'render' => function ($row) {
            return escapeHtml(($row['min_player'] ?? '') . ' - ' . ($row['max_player'] ?? ''));
        }],
        ['label' => 'Durasi', 'key' => 'duration_minutes', 'suffix' => ' menit', 'nowrap' => true],
        ['label' => 'Harga', 'key' => 'price', 'format' => 'rupiah', 'align_right' => true, 'nowrap' => true],
        ['label' => 'Gambar', 'key' => 'img', 'format' => 'image'],
        ['label' => 'Deskripsi', 'key' => 'description', 'format' => 'truncate'],
    ],
    'fields' => [
        ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
        ['name' => 'theme_id', 'label' => 'Theme', 'type' => 'select', 'required' => true, 'options' => "SELECT id, NAME AS label FROM theme ORDER BY NAME"],
        ['name' => 'vibe_id', 'label' => 'Vibe', 'type' => 'select', 'required' => true, 'options' => "SELECT id, NAME AS label FROM vibes ORDER BY NAME"],
        ['name' => 'min_player', 'label' => 'Pemain Minimal', 'type' => 'number', 'required' => true],
        ['name' => 'max_player', 'label' => 'Pemain Maksimal', 'type' => 'number', 'required' => true],
        ['name' => 'duration_minutes', 'label' => 'Durasi (menit)', 'type' => 'number', 'required' => true],
        ['name' => 'price', 'label' => 'Harga', 'type' => 'number', 'required' => true],
        ['name' => 'img', 'label' => 'Gambar (path/URL)', 'type' => 'text'],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
    ],
];

include __DIR__ . '/crud.php';