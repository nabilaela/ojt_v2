<?php
session_start();
include "../config.php";
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../login.php?error=Silakan login dulu");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Ganti Password - Admin</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
  
    <!-- HEADER (Hanya Judul di Tengah) -->
    <div class="admin-header">
      <h1>Ganti Password Admin</h1>
    </div>

    <main>
      <h2>Ubah Kata Sandi</h2>
      <?php if (isset($_GET['error'])): ?>
        <div class="message error"><?= htmlspecialchars($_GET['error']) ?></div>
      <?php endif; ?>
      <?php if (isset($_GET['success'])): ?>
        <div class="message success"><?= htmlspecialchars($_GET['success']) ?></div>
      <?php endif; ?>

      <form method="POST" action="change_password_process.php">
        <label>Password Lama:</label>
        <input type="password" name="old_password" required>
        
        <label>Password Baru:</label>
        <input type="password" name="new_password" required>
        
        <label>Konfirmasi Password Baru:</label>
        <input type="password" name="confirm_password" required>
        
        <button type="submit">Update Password</button>
      </form>
      <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>
    </main>

    <footer>
      <p>&copy; 2025 JDI CMS. All rights reserved.</p>
    </footer>
  </div>
</body>
</html>