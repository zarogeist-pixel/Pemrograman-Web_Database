<?php
include 'koneksi.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$bio = $_POST['bio'];

try {
    $stmt = $db->prepare("INSERT INTO users (name, email, password, bio) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $password, $bio]);
    echo "Registrasi berhasil. <a href='login.php'>Login sekarang</a>";
} catch (PDOException $e) {
    echo "Registrasi gagal: " . $e->getMessage();
}
?>
