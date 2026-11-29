<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (strtolower(trim($_SESSION['roles'] ?? '')) !== 'admin') {
    header("Location: login.php?denied=1");
    exit;
}