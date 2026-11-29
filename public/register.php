<?php
include_once 'database-connection.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: homepage.php");
    exit;
}

require_once __DIR__ . '/../actions/register.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Nexus Board Game Cafe</title>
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
            <span class="auth-badge">Join the community</span>
            <h2 class="auth-headline">Start Your Gaming Journey With Us</h2>
            <p class="auth-lead">Buat akun Nexus untuk mulai reservasi meja, akses katalog ratusan board game, dan dapatkan penawaran eksklusif setiap minggu.</p>
        </div>

        <div class="auth-card">
            <h1 class="auth-title">Create account</h1>
            <p class="auth-subtitle">Isi data diri kamu untuk mendaftar.</p>

            <?php if ($error != "") { ?>
                <p class="auth-alert auth-alert-error" role="alert"><?= htmlspecialchars($error) ?></p>
            <?php } ?>

            <form method="post" class="auth-form">
                <div>
                    <label for="names" class="auth-label">Name</label>
                    <input type="text" id="names" name="names" value="<?= htmlspecialchars($name) ?>" required autocomplete="name" placeholder="masukkan nama lengkap kamu" class="auth-input">
                </div>

                <div>
                    <label for="email" class="auth-label">Email address</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required autocomplete="email" placeholder="masukkan email kamu (contoh: player@nexuscafe.com)" class="auth-input">
                </div>

                <div>
                    <label for="password" class="auth-label">Password</label>
                    <input type="password" id="password" name="password" required minlength="6" autocomplete="new-password" placeholder="masukkan kata sandi (minimal 6 karakter)" class="auth-input">
                </div>

                <div>
                    <label for="password_confirm" class="auth-label">Confirm password</label>
                    <input type="password" id="password_confirm" name="password_confirm" required minlength="6" autocomplete="new-password" placeholder="ulangi kata sandi" class="auth-input">
                </div>

                <button type="submit" class="auth-submit">Register</button>
            </form>

            <p class="auth-switch">
                Sudah punya akun? <a href="login.php" class="auth-link">Masuk</a>
            </p>
        </div>

    </main>

    <footer class="auth-footer">
        &copy; 2026 Nexus Board Game Cafe. Connect, Play, &amp; Unwind.
    </footer>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordConfirmationInput = document.getElementById('password_confirm');

        function validatePasswordMatch() {
            passwordConfirmationInput.setCustomValidity(passwordConfirmationInput.value !== passwordInput.value ? 'Password tidak sama' : '');
        }

        passwordInput.addEventListener('input', validatePasswordMatch);
        passwordConfirmationInput.addEventListener('input', validatePasswordMatch);
    </script>

</body>
</html>