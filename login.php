<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: profile.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="auth-wrapper">
        <div class="brand-header">
            <div class="brand-logo">🦁</div>
            <div class="brand-name">ZaraApp</div>
        </div>

        <div class="card">
            <div class="card-title dela">Selamat Datang!</div>
            <div class="card-subtitle">Masuk ke akun Anda untuk melanjutkan</div>

            <form action="proses_login.php" method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="email@contoh.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit">Login</button>
            </form>

            <div class="auth-footer">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </div>
        </div>
    </div>
</body>
</html>