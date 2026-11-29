<?php
require_once __DIR__ . '/../repositories/user-repository.php';

$error = "";
$email = "";
$justRegistered = isset($_GET['registered']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = UserRepository::findByEmail($connection, $email);

    $isPasswordValid = false;
    if ($user) {
        $passwordInfo = password_get_info($user['passwords']);
        if ($passwordInfo['algo']) {
            $isPasswordValid = password_verify($password, $user['passwords']);
        } else {
            $isPasswordValid = hash_equals($user['passwords'], $password);
            if ($isPasswordValid) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                UserRepository::updatePassword($connection, (int) $user['id'], $hash);
            }
        }
    }

    if ($isPasswordValid) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['names'] = $user['names'];
        $_SESSION['roles'] = $user['roles'];

        if (isset($_POST['remember'])) {
            setcookie(session_name(), session_id(), [
                'expires' => time() + 2592000,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        header("Location: homepage.php");
        exit;
    }

    $error = "Email atau password salah";
}
