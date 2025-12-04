<?php
session_start();
include "../config.php";
if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php?error=Silakan login dulu");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Admin - JDI</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <!-- HEADER (Hanya Judul di Tengah) -->
    <div class="admin-header">
      <h1>Dashboard Admin</h1>
    </div>

    <!-- KONTEN UTAMA (Menu Ikon + Teks) -->
    <div class="admin-card">
      <h2>Selamat datang, <?= htmlspecialchars($_SESSION['admin_name']) ?>!</h2>
      <p>Gunakan menu di bawah ini untuk mengelola konten Sertifikasi Barista LSP Pariwisata Jana Dharma Indonesia.</p>

      <!-- Menu Ikon -->
<div class="icon-menu-grid">
  <!-- Tambah Posting -->
  <a href="post_add.php" class="icon-menu-item">
    <img src="../uploads/icon_add.png" alt="Tambah Posting" class="icon-img">
    <span>Tambah Posting Baru</span>
  </a>

  <!-- Daftar Posting -->
  <a href="post_list.php" class="icon-menu-item">
    <img src="../uploads/icon_list.png" alt="Daftar Posting" class="icon-img">
    <span>Lihat Semua Posting</span>
  </a>

  <!-- Ganti Password -->
  <a href="change_password.php" class="icon-menu-item">
    <img src="../uploads/icon_password.png" alt="Ganti Password" class="icon-img">
    <span>Ubah Password Admin</span>
  </a>

  <!-- Logout -->
  <a href="logout.php" class="icon-menu-item logout-btn">
    <img src="../uploads/icon_logout.png" alt="Logout" class="icon-img">
    <span>Logout Sekarang</span>
  </a>
</div>
    </div>

    <footer>
      <p>&copy; 2025 LSP Pariwisata JDI. All rights reserved.</p>
    </footer>
  </div>
</body>
</html>