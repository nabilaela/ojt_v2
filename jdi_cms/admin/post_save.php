<?php
session_start();
include "../config.php";
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../login.php?error=Silakan login dulu");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image_name = "";

    // ✅ INI YANG ANDA LUPA: TANDA { }
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image_name);
    }

    // Simpan ke database
    $sql = "INSERT INTO posts (title, content, image, created_at) VALUES (?, ?, ?, NOW())";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("sss", $title, $content, $image_name);

    if ($stmt->execute()) {
        header("Location: post_list.php?success=Postingan berhasil disimpan");
    } else {
        header("Location: post_add.php?error=Gagal menyimpan");
    }
    exit();
}
?>