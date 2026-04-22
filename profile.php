<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="page-wrapper">
        <div class="page-header-inner">
            <div class="avatar"><?= strtoupper(substr(htmlspecialchars($user['name']), 0, 1)) ?></div>
            <div class="page-title dela"><?= htmlspecialchars($user['name']) ?></div>
            <div class="page-desc">Kelola informasi profil Anda</div>
        </div>

        <div class="card-wide">
            <div class="profile-grid">
                <div class="profile-field">
                    <div class="profile-field-label">ID</div>
                    <div class="profile-field-value">#<?= htmlspecialchars($user['id']) ?></div>
                </div>
                <div class="profile-field">
                    <div class="profile-field-label">Nama</div>
                    <div class="profile-field-value"><?= htmlspecialchars($user['name']) ?></div>
                </div>
                <div class="profile-field">
                    <div class="profile-field-label">Email</div>
                    <div class="profile-field-value"><?= htmlspecialchars($user['email']) ?></div>
                </div>
                <div class="profile-field">
                    <div class="profile-field-label">Bio</div>
                    <div class="profile-field-value"><?= htmlspecialchars($user['bio']) ?></div>
                </div>
            </div>

            <div class="nav-links">
                <a href="daftar_user.php" class="nav-link nav-link-primary">Daftar User</a>
                <a href="edit_profile.php" class="nav-link nav-link-neutral">Edit Profil</a>
                <a href="logout.php" class="nav-link nav-link-danger">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>