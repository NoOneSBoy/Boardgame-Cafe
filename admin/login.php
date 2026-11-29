<?php
require_once __DIR__ . '/../public/database-connection.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id']) && strtolower(trim($_SESSION['roles'] ?? '')) === 'admin') {
    header("Location: index.php");
    exit;
}

$error = "";
$email = "";

if (isset($_GET['denied'])) {
    $error = "Akun yang sedang login bukan admin. Masuk dengan akun admin.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $statement = mysqli_prepare($connection, "SELECT id, names, email, passwords, roles FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($statement, "s", $email);
    mysqli_stmt_execute($statement);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($statement));

    $isPasswordValid = false;
    if ($user) {
        $passwordInfo = password_get_info($user['passwords']);

        if ($passwordInfo['algo']) {
            $isPasswordValid = password_verify($password, $user['passwords']);
        } else {
            $isPasswordValid = hash_equals($user['passwords'], $password);
            if ($isPasswordValid) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $updateStatement = mysqli_prepare($connection, "UPDATE users SET passwords = ? WHERE id = ?");
                mysqli_stmt_bind_param($updateStatement, "si", $hash, $user['id']);
                mysqli_stmt_execute($updateStatement);
            }
        }
    }

    if (!$isPasswordValid) {
        $error = "Email atau password salah";
    } elseif (strtolower(trim($user['roles'] ?? '')) !== 'admin') {
        $error = "Akun ini bukan admin";
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['names'] = $user['names'];
        $_SESSION['roles'] = $user['roles'];

        header("Location: index.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Nexus Board Game Cafe</title>
    <link rel="icon" href="../assets/logo-nexus-icon.png" type="image/png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
<?php readfile(__DIR__ . '/../style/auth.css'); ?>
    </style>
</head>
<body>

    <header class="auth-header">
        <a href="../public/homepage.php" class="auth-logo" title="Nexus">
            <img src="../assets/logo-nexus-icon.png" alt="Nexus Board Game Cafe" class="auth-logo-icon">
            <span class="auth-logo-text">Nexus</span>
        </a>
    </header>

    <main class="auth-main">
        <div class="auth-intro">
            <span class="auth-badge">Admin Portal</span>
            <h2 class="auth-headline">Kelola Operasional Nexus Cafe</h2>
            <p class="auth-lead">Masuk menggunakan akun administrator untuk mengelola meja, katalog board game, reservasi, dan metode pembayaran.</p>
        </div>

        <div class="auth-card">
            <h1 class="auth-title">Admin Login</h1>
            <p class="auth-subtitle">Halaman ini khusus untuk administrator Nexus.</p>

            <?php if ($error != "") { ?>
                <p class="auth-alert auth-alert-error" role="alert"><?= htmlspecialchars($error) ?></p>
            <?php } ?>

            <form method="post" class="auth-form">
                <div>
                    <label for="admin-email" class="auth-label">Email address</label>
                    <input type="email" id="admin-email" name="email" value="<?= htmlspecialchars($email) ?>" required autocomplete="email" placeholder="masukkan email admin" class="auth-input">
                </div>

                <div>
                    <label for="admin-password" class="auth-label">Password</label>
                    <input type="password" id="admin-password" name="password" required autocomplete="current-password" placeholder="masukkan kata sandi" class="auth-input">
                </div>

                <button type="submit" class="auth-submit">SIGN IN</button>
            </form>

            <p class="auth-switch">
                <a href="../public/login.php" class="auth-link">Kembali ke login website</a>
            </p>
        </div>
    </main>

    <footer class="auth-footer">
        &copy; <?= date('Y') ?> Nexus Board Game Cafe. Connect, Play, &amp; Unwind.
    </footer>

</body>
</html>