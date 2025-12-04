<?php
session_start();
include "../config.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM admin WHERE username='$username' AND password='$password' LIMIT 1";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 1) {
    $data = mysqli_fetch_assoc($result);
    $_SESSION['admin_login'] = true;
    $_SESSION['admin_name'] = $data['username'];
    header("Location: dashboard.php");
    exit();
} else {
    header("Location: login.php?error=Username atau password salah");
    exit();
}
?>