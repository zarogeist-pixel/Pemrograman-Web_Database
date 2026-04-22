<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$success = false;

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $bio  = $_POST['bio'];

    $stmt = $db->prepare("UPDATE users SET name=?, bio=? WHERE id=?");
    $stmt->execute([$name, $bio, $user['id']]);

    $stmt2 = $db->prepare("SELECT * FROM users WHERE id=?");
    $stmt2->execute([$user['id']]);
    $_SESSION['user'] = $stmt2->fetch(PDO::FETCH_ASSOC);
    $user = $_SESSION['user'];
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="auth-wrapper">
        <div class="card">
            <div class="card-title">Edit Profil</div>
            <div class="card-subtitle">Perbarui nama dan bio Anda</div>

            <?php if ($success): ?>
                <div class="alert alert-success">Profil berhasil diperbarui!</div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Bio</label>
                    <textarea name="bio"><?= htmlspecialchars($user['bio']) ?></textarea>
                </div>
                <button name="update" type="submit">Simpan perubahan</button>
            </form>

            <div class="auth-footer">
                <a href="profile.php">Kembali ke Profil</a>
            </div>
        </div>
    </div>
</body>
</html>