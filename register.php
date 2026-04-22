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
    <title>Register</title>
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
            <div class="card-title dela">Buat Akun</div>
            <div class="card-subtitle">Isi data di bawah untuk mendaftar</div>

            <form action="proses_register.php" method="POST">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" placeholder="Nama lengkap" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="email@contoh.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label>Bio</label>
                    <textarea name="bio" placeholder="Ceritakan sedikit tentang diri Anda..."></textarea>
                </div>
                <button type="submit">Daftar</button>
            </form>

            <div class="auth-footer">
                Sudah punya akun? <a href="login.php">Login</a>
            </div>
        </div>
    </div>
</body>
</html>