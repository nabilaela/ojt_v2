<?php
session_start();
include "../config.php";
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../login.php?error=Silakan login dulu");
    exit();
}

$old = $_POST['old_password'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT password FROM admin LIMIT 1"));

if ($old !== $data['password']) {
    header("Location: change_password.php?error=Password lama salah");
    exit();
}
if ($new !== $confirm) {
    header("Location: change_password.php?error=Konfirmasi password tidak cocok");
    exit();
}

mysqli_query($koneksi, "UPDATE admin SET password='$new'");
header("Location: change_password.php?success=Password berhasil diganti");
exit();
?>