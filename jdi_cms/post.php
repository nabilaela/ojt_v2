<?php
include "config.php";
$id = (int)$_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM posts WHERE id = $id");
$post = mysqli_fetch_assoc($result);

if (!$post) {
    die('
    <div style="text-align:center; padding:60px 20px; font-family:Segoe UI; color:#6b7280;">
        <h2>Artikel tidak ditemukan.</h2>
        <p><a href="index.php" style="color:#10b981; text-decoration:none; font-weight:bold;">← Kembali ke Beranda</a></p>
    </div>
    ');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($post['title']) ?> - LSP PARIWISATA JDI</title>
  <style>
    :root {
      --primary: #2c5282;
      --secondary: #4f46e5;
      --accent: #10b981;
      --light: #f8fafc;
      --text: #1e293b;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: var(--light);
      color: var(--text);
      line-height: 1.7;
      padding: 0;
    }

    .back-link {
      display: inline-block;
      margin: 25px 20px;
      color: var(--accent);
      text-decoration: none;
      font-weight: bold;
      padding: 8px 16px;
      border: 1px solid var(--accent);
      border-radius: 20px;
      transition: all 0.3s;
    }

    .back-link:hover {
      background: var(--accent);
      color: white;
    }

    .container {
      max-width: 850px;
      margin: 0 auto;
      padding: 0 20px 40px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      padding: 30px;
      border: 1px solid #e2e8f0;
    }

    .post-title {
      color: var(--primary);
      font-size: 2.2em;
      margin-bottom: 15px;
      line-height: 1.3;
    }

    .post-meta {
      color: #6b7280;
      font-size: 0.95em;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 1px solid #eee;
    }

    .post-image {
      width: 100%;
      height: auto;
      border-radius: 10px;
      margin: 20px 0;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border: 1px solid #e2e8f0;
    }

    .post-content {
      margin-top: 20px;
      font-size: 1.05em;
      line-height: 1.8;
    }

    /* ✅ TAMBAHKAN GAYA UNTUK ELEMEN HTML DASAR */
    .post-content p {
      margin: 15px 0;
    }

    .post-content strong {
      color: var(--primary);
      font-weight: 700;
    }

    .post-content em {
      font-style: italic;
    }

    .post-content ul,
    .post-content ol {
      margin: 15px 0;
      padding-left: 30px;
    }

    .post-content ul li,
    .post-content ol li {
      margin-bottom: 8px;
    }

    .post-content img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
      margin: 15px 0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      border: 1px solid #e2e8f0;
    }

    footer {
      text-align: center;
      padding: 20px;
      color: #6b7280;
      font-size: 0.9em;
      border-top: 1px solid #eee;
      margin-top: 40px;
    }
  </style>
</head>
<body>
  <a href="index.php" class="back-link">← Kembali ke Beranda</a>

  <div class="container">
    <h1 class="post-title"><?= htmlspecialchars($post['title']) ?></h1>
    <div class="post-meta">Dipublikasikan pada: <?= date('d F Y \p\u\u\l H:i', strtotime($post['created_at'])) ?></div>

    <?php if (!empty($post['image'])): ?>
      <img src="uploads/<?= htmlspecialchars($post['image']) ?>" alt="Gambar Posting" class="post-image">
    <?php endif; ?>

    <!-- ✅ INI SUDAH BENAR: TAMPILKAN HTML LANGSUNG -->
    <div class="post-content">
      <?= $post['content'] ?>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 LSP Pariwisata Jana Dharma Indonesia</p>
  </footer>
</body>
</html>