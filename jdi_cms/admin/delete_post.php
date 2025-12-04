<?php
session_start();
include "../config.php";
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../login.php?error=Silakan login dulu");
    exit();
}

$id = (int)$_GET['id'];
$post = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT image FROM posts WHERE id = $id"));

if ($post && !empty($post['image']) && file_exists("../uploads/" . $post['image'])) {
    unlink("../uploads/" . $post['image']);
}

mysqli_query($koneksi, "DELETE FROM posts WHERE id = $id");
header("Location: post_list.php?success=Post berhasil dihapus");
exit();
?>