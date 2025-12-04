<?php
session_start();
include "../config.php";
if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php?error=Silakan login dulu");
    exit();
}

$result = mysqli_query($koneksi, "SELECT * FROM posts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Postingan - Admin</title>
  <style>
    :root {
      --primary: #2c5282;
      --secondary: #4f46e5;
      --accent: #10b981;
      --light: #f8fafc;
      --text: #1e293b;
      --border: #e2e8f0;
      --danger: #ef4444;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: var(--light); /* ✅ Background seperti frontend */
      color: var(--text);
      line-height: 1.6;
      padding: 0;
    }

    .container {
      max-width: 1100px;
      margin: 25px auto;
      padding: 0 20px;
    }

    /* --- HEADER ADMIN (tanpa navbar) --- */
    .admin-header {
      background: linear-gradient(135deg, var(--primary), #3b82f6);
      color: white;
      padding: 30px;
      border-radius: 12px;
      margin-bottom: 30px;
      display: flex;
      justify-content: center;
      align-items: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .admin-header h1 {
      font-size: 1.8em;
      margin: 0;
      color: inherit;
    }

    /* --- MESSAGES --- */
    .message {
      padding: 12px;
      margin: 0 0 25px;
      border-radius: 8px;
      font-weight: bold;
      text-align: center;
    }

    .success {
      background: #dcfce7;
      color: #166534;
      border: 1px solid #bbf7d0;
    }

    /* --- TABEL YANG DIPERBAIKI --- */
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      margin-bottom: 30px;
    }

    th {
      background: #3b82f6;
      color: white;
      padding: 16px 20px;
      text-align: left;
      font-weight: 600;
      font-size: 1em;
    }

    td {
      padding: 16px 20px;
      border-bottom: 1px solid var(--border);
    }

    tr:last-child td {
      border-bottom: none;
    }

    tr:hover {
      background: #f0f7ff;
    }

    /* Action Links */
    .action-links a {
      display: inline-block;
      margin-right: 12px;
      text-decoration: none;
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 6px;
      transition: all 0.2s;
    }

    .action-links a:nth-child(1) { /* Edit */
      background: var(--secondary);
      color: white;
    }

    .action-links a:nth-child(1):hover {
      background: #4338ca;
    }

    .action-links a:nth-child(2) { /* Hapus */
      background: var(--danger);
      color: white;
    }

    .action-links a:nth-child(2):hover {
      background: #dc2626;
    }

    /* --- TOMBOL KEMBALI YANG LEBIH MENARIK --- */
    .back-to-dashboard {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: var(--secondary);
      color: white;
      text-decoration: none;
      padding: 12px 24px;
      border-radius: 50px;
      font-weight: bold;
      font-size: 1em;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
    }

    .back-to-dashboard:hover {
      background: #4338ca;
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(79, 70, 229, 0.4);
    }

    .back-to-dashboard svg {
      width: 18px;
      height: 18px;
    }

    footer {
      text-align: center;
      margin-top: 40px;
      padding: 20px;
      color: #64748b;
      font-size: 0.9em;
      border-top: 1px solid var(--border);
    }

    .no-posts {
      text-align: center;
      padding: 40px;
      color: #6b7280;
      font-size: 1.2em;
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Header hanya judul, tanpa navbar -->
    <div class="admin-header">
      <h1>Daftar Postingan</h1>
    </div>

    <?php if (isset($_GET['success'])): ?>
      <div class="message success"><?= htmlspecialchars($_GET['success']) ?></div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($result) == 0): ?>
      <div class="no-posts">Belum ada postingan yang dibuat.</div>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Dibuat Pada</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['title']) ?></td>
              <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
              <td class="action-links">
                <a href="post_edit.php?id=<?= $row['id'] ?>">Edit</a>
                <a href="delete_post.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php endif; ?>

    <!-- Tombol Kembali ke Dashboard yang Diperbaiki -->
    <a href="dashboard.php" class="back-to-dashboard">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12.75 19.5l-4.5-4.5 4.5-4.5 1.061 1.06-2.56 2.561H19.5v1.5H11.251l2.56 2.56L12.75 19.5z" />
      </svg>
      Kembali ke Dashboard
    </a>

    <footer>
      <p>&copy; 2025 LSP Pariwisata Jana Dharma Indonesia. All rights reserved.</p>
    </footer>
  </div>
</body>
</html>