<?php
include_once 'database-connection.php';

ini_set('session.gc_maxlifetime', 2592000);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: homepage.php");
    exit;
}

require_once __DIR__ . '/../actions/login.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Nexus Board Game Cafe</title>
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
        <a href="homepage.php" class="auth-logo" title="Nexus">
            <img src="../assets/logo-nexus-icon.png" alt="Nexus Board Game Cafe" class="auth-logo-icon">
            <span class="auth-logo-text">Nexus</span>
        </a>
    </header>

    <main class="auth-main">

        <div class="auth-intro">
            <span class="auth-badge">Welcome to Nexus</span>
            <h2 class="auth-headline">Ready for Your Next Roll?</h2>
            <p class="auth-lead">Masuk ke akun kamu untuk memesan meja, melihat koleksi game favorit, dan mengumpulkan poin di Nexus Board Game Cafe.</p>
        </div>

        <div class="auth-card">
            <h1 class="auth-title">Welcome back</h1>
            <p class="auth-subtitle">Silakan masuk menggunakan akun Nexus kamu.</p>

            <?php if ($justRegistered) { ?>
                <p class="auth-alert auth-alert-ok" role="status">Registrasi berhasil, silakan masuk.</p>
            <?php } ?>

            <?php if ($error != "") { ?>
                <p class="auth-alert auth-alert-error" role="alert"><?= htmlspecialchars($error) ?></p>
            <?php } ?>

            <form method="post" class="auth-form">
                <div>
                    <label for="email" class="auth-label">Email address</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required autocomplete="email" placeholder="masukkan email kamu (contoh: player@gmail.com)" class="auth-input">
                </div>

                <div>
                    <label for="password" class="auth-label">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="masukkan kata sandi" class="auth-input">
                </div>

                <label class="auth-remember">
                    <input type="checkbox" name="remember" class="auth-checkbox">
                    Ingat saya
                </label>

                <button type="submit" class="auth-submit">Sign in</button>
            </form>

            <p class="auth-switch">
                Belum punya akun? <a href="register.php" class="auth-link">Daftar</a>
            </p>
        </div>

    </main>

    <footer class="auth-footer">
        &copy; 2026 Nexus Board Game Cafe. Connect, Play, &amp; Unwind.
    </footer>

</body>
</html>