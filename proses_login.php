<?php
session_start();
include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
$query = $db->query($sql);
$user = $query->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $_SESSION['user'] = $user;
    header("Location: profile.php");
    exit;
} else {
    echo "Login gagal. Email atau password salah. <a href='login.php'>Coba lagi</a>";
}
?>
