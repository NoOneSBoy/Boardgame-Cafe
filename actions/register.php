<?php
require_once __DIR__ . '/../repositories/user-repository.php';

$error = "";
$name = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['names'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirmation = $_POST['password_confirm'] ?? '';

    if ($name === '' || $email === '' || $password === '' || $passwordConfirmation === '') {
        $error = "Semua kolom wajib diisi";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter";
    } elseif (!hash_equals($password, $passwordConfirmation)) {
        $error = "Konfirmasi password tidak sama";
    } elseif (UserRepository::emailExists($connection, $email)) {
        $error = "Email sudah terdaftar";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        UserRepository::create($connection, $name, $email, $hash, "user");
        header("Location: login.php?registered=1");
        exit;
    }
}