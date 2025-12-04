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
  <title>Tambah Post - Admin</title>
  <link rel="stylesheet" href="assets/style.css">
  <!-- ✅ TANPA SPASI DI AKHIR -->
  <script src="https://cdn.ckeditor.com/ckeditor5/41.2.4/classic/ckeditor.js"></script>
</head>
<body>
  <div class="container">
    <div class="admin-header">
      <h1>Tambah Posting Baru</h1>
      <a href="logout.php" class="header-logout-btn">Logout</a>
    </div>

    <div class="admin-card">
      <form action="post_save.php" method="POST" enctype="multipart/form-data">
        <label>Judul Post:</label>
        <input type="text" name="title" required>

        <label>Isi Konten:</label>
        <div id="editor"></div>
        <textarea name="content" id="content-hidden" style="display:none;"></textarea>

        <label>Gambar (opsional, format PNG):</label>
        <input type="file" name="image" accept=".png,.jpg,.jpeg">
        <div class="form-actions">
  <button type="submit">Simpan Postingan</button>
  <a href="dashboard.php" class="back-link">Kembali ke Dashboard</a>
</div>
        
        class="back-link">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12.75 19.5l-4.5-4.5 4.5-4.5 1.061 1.06-2.56 2.561H19.5v1.5H11.251l2.56 2.56L12.75 19.5z" />
        </svg>
        Kembali ke Dashboard
      </a>
    </div>

    <footer>
      <p>&copy; 2025 LSP Pariwisata JDI</p>
    </footer>
  </div>

  <script>
    ClassicEditor
      .create(document.querySelector('#editor'), {
        toolbar: ['bold', 'italic', 'underline', 'bulletedList', 'numberedList', 'link', 'undo', 'redo']
      })
      .then(editor => {
        editor.model.document.on('change:data', () => {
          document.querySelector('#content-hidden').value = editor.getData();
        });
      })
      .catch(error => {
        console.error(error);
      });
  </script>
</body>
</html>