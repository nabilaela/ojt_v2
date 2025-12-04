<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LSP Pariwisata Jana Dharma Indonesia</title>
  <style>
    :root {
      --primary: #2c5282;
      --secondary: #4f46e5;
      --accent: #10b981;
      --light: #f8fafc;
      --text: #1e293b;
      --border: #e2e8f0;
      --gray: #6b7280;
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
      line-height: 1.6;
    }

    /* === LOGIN ADMIN BUTTON === */
.admin-login-btn {
  position: absolute;
  top: 20px;
  right: 20px;
  background: rgba(255, 255, 255, 0.2);
  color: white;
  text-decoration: none;
  padding: 8px 16px;
  border-radius: 20px;
  font-size: 0.95em;
  font-weight: 600;
  transition: background 0.3s;
  backdrop-filter: blur(4px);
  border: 1px solid rgba(255,255,255,0.3);
}

.admin-login-btn:hover {
  background: rgba(255, 255, 255, 0.3);
  text-decoration: none;
}

    /* === JUMBOTRON (HERO SECTION) === */
    .jumbotron {
      background: linear-gradient(135deg, var(--primary), #3b82f6);
      color: white;
      padding: 60px 20px;
      text-align: center;
      border-radius: 0 0 20px 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
      margin-bottom: 40px;
    }

    .logo-container {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 20px;
      margin-bottom: 20px;
    }

    .logo {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      overflow: hidden;
      border: 3px solid rgba(255,255,255,0.3);
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      background: white;
    }

    .logo img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .jumbotron h1 {
      font-size: 2.4em;
      margin-bottom: 12px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .jumbotron p {
      max-width: 750px;
      margin: 0 auto 24px;
      opacity: 0.95;
      font-size: 1.15em;
    }

    .btn-cta {
      display: inline-block;
      background: var(--accent);
      color: white;
      text-decoration: none;
      padding: 12px 32px;
      border-radius: 50px;
      font-weight: bold;
      font-size: 1.1em;
      transition: all 0.3s;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-cta:hover {
      background: #0da271;
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(16, 185, 129, 0.4);
    }

    /* === CONTAINER === */
    .container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* === SECTION CARDS (LAYANAN) === */
    .section-title {
      text-align: center;
      margin: 50px 0 30px;
      color: var(--primary);
      font-size: 1.8em;
    }

    .feature-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 24px;
      margin-bottom: 50px;
    }

    .feature-card {
      background: white;
      border-radius: 14px;
      padding: 28px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      border: 1px solid var(--border);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .feature-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .feature-card h3 {
      color: var(--primary);
      margin-bottom: 14px;
      font-size: 1.3em;
    }

    .feature-card p {
      color: var(--gray);
      line-height: 1.6;
    }

    /* === DAFTAR ARTIKEL === */
    .post-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px;
      margin-top: 20px;
    }

    .post-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      border: 1px solid var(--border);
    }

    .post-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }

    .post-image {
      width: 100%;
      height: 180px;
      background: #f0f4f8;
      border-bottom: 3px solid var(--secondary);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gray);
      font-style: italic;
      font-size: 0.95em;
    }

    .post-content {
      padding: 20px;
    }

    .post-content h2 a {
      color: var(--primary);
      text-decoration: none;
      font-size: 1.35em;
      font-weight: 600;
      transition: color 0.3s;
    }

    .post-content h2 a:hover {
      color: var(--accent);
    }

    .post-meta {
      color: var(--gray);
      font-size: 0.9em;
      margin: 10px 0;
    }

    .read-more {
      display: inline-block;
      margin-top: 12px;
      color: var(--accent);
      text-decoration: none;
      font-weight: bold;
      padding: 8px 16px;
      border: 1px solid var(--accent);
      border-radius: 20px;
      transition: all 0.3s;
    }

    .read-more:hover {
      background: var(--accent);
      color: white;
    }

    .no-posts {
      text-align: center;
      padding: 50px 20px;
      color: var(--gray);
      font-size: 1.2em;
    }

    /* === FOOTER === */
    footer {
      text-align: center;
      padding: 30px 20px;
      background: var(--light);
      color: var(--gray);
      font-size: 0.95em;
      border-top: 1px solid var(--border);
      margin-top: 40px;
    }

    /* === MOBILE RESPONSIVE === */
    @media (max-width: 768px) {
      .jumbotron {
        padding: 40px 15px;
      }
      .jumbotron h1 {
        font-size: 2em;
      }
      .btn-cta {
        padding: 10px 24px;
        font-size: 1em;
      }
      .section-title {
        font-size: 1.5em;
      }
      .feature-card, .post-card {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <!-- JUMBOTRON -->
  <div class="jumbotron" style="position: relative;">
    <a href="admin/login.php" class="admin-login-btn">Login Admin</a>
    <div class="container">
      <div class="logo-container">
        <div class="logo">
          <img src="uploads/logo_jdi.png" alt="Logo JDI">
        </div>
        <div>
          <h1>LSP Pariwisata Jana Dharma Indonesia</h1>
          <p>Informasi sertifikasi skema barista LSP Pariwisata Jana Dharma Indonesia.</p>
          <a href="#articles" class="btn-cta">Lihat Informasi Terbaru</a>
        </div>
      </div>
    </div>
  </div>

  <div class="container">

    <!-- SECTION CARDS -->
    <section>
      <h2 class="section-title">Layanan Kami</h2>
      <div class="feature-cards">
        <div class="feature-card">
          <h3>Sertifikasi Resmi</h3>
          <p>Program sertifikasi kompetensi bidang pariwisata yang diakui BNSP dan berlaku nasional.</p>
        </div>
        <div class="feature-card">
          <h3>Uji Kompetensi</h3>
          <p>Uji oleh asesor berlisensi dengan standar nasional profesi pariwisata.</p>
        </div>
        <div class="feature-card">
          <h3>Sertifikat BNSP</h3>
          <p>Sertifikat berlaku seumur hidup dan diakui oleh industri pariwisata di seluruh Indonesia.</p>
        </div>
      </div>
    </section>

    <!-- DAFTAR ARTIKEL -->
    <section id="articles">
      <h2 class="section-title">Artikel & Pengumuman</h2>
      <?php
      $result = mysqli_query($koneksi, "SELECT * FROM posts ORDER BY created_at DESC");
      if (mysqli_num_rows($result) == 0) {
          echo '<div class="no-posts">Belum ada artikel yang dipublikasikan.</div>';
      } else {
          echo '<div class="post-grid">';
          while ($row = mysqli_fetch_assoc($result)):
      ?>
        <div class="post-card">
          <?php if (!empty($row['image'])): ?>
            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Gambar Posting" class="post-image">
          <?php else: ?>
            <div class="post-image">Tidak ada gambar</div>
          <?php endif; ?>
          <div class="post-content">
            <h2><a href="post.php?id=<?= $row['id'] ?>"><?= htmlspecialchars($row['title']) ?></a></h2>
            <div class="post-meta"><?= date('d M Y', strtotime($row['created_at'])) ?></div>
            <?php
$content = $row['content'];
$plain_text = strip_tags($content);
$excerpt = substr($plain_text, 0, 150);
if (strlen($plain_text) > 150) {
    $excerpt .= '...';
}
?>
<p><?= htmlspecialchars($excerpt) ?></p>
            
            <a href="post.php?id=<?= $row['id'] ?>" class="read-more">Baca Selengkapnya</a>
          </div>
        </div>
      <?php endwhile; echo '</div>'; } ?>
    </section>

  </div>

  <footer>
    <p>&copy; 2025 LSP Pariwisata Jana Dharma Indonesia. All rights reserved.</p>
  </footer>

</body>
</html>