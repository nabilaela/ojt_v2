<?php
session_start();
include "../config.php";
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../login.php?error=Silakan login dulu");
    exit();
}

$id = (int)$_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM posts WHERE id = $id");
$post = mysqli_fetch_assoc($result);
if (!$post) die("Post tidak ditemukan!");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = $_POST['content'];
    $image_name = $post['image'];

    if (empty($title)) {
        $error = "Judul tidak boleh kosong";
    } else {
        if (!empty($_FILES['image']['name'])) {
            if (!empty($post['image']) && file_exists("../uploads/" . $post['image'])) {
                unlink("../uploads/" . $post['image']);
            }
            $image_name = time() . "_" . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image_name);
        }

        $stmt = $koneksi->prepare("UPDATE posts SET title = ?, content = ?, image = ? WHERE id = ?");
        $stmt->bind_param("sssi", $title, $content, $image_name, $id);

        if ($stmt->execute()) {
            header("Location: post_list.php?success=Post berhasil diperbarui");
            exit();
        } else {
            $error = "Gagal memperbarui: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Post - Admin</title>
  <link rel="stylesheet" href="assets/style.css">
  <!-- ✅ TANPA SPASI DI AKHIR -->
  <script src="https://cdn.ckeditor.com/ckeditor5/41.2.4/classic/ckeditor.js"></script>
</head>
<body>
  <div class="container">
    <header>
      <h1>Edit Postingan</h1>
      <nav>
        <ul>
          <li><a href="dashboard.php">Dashboard</a></li>
          <li><a href="post_list.php">Daftar Post</a></li>
          <li><a href="logout.php" style="color: #e74c3c;">Logout</a></li>
        </ul>
      </nav>
    </header>

    <main>
      <?php if (isset($error)): ?>
        <div style="color:red; margin-bottom:15px;"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <h2>Edit: <?= htmlspecialchars($post['title']) ?></h2>
      <form action="" method="POST" enctype="multipart/form-data">
        <label>Judul:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
        
        <label>Konten:</label>
        <div id="editor"><?= $post['content'] ?></div>
        <textarea name="content" id="content-hidden" style="display:none;"><?= $post['content'] ?></textarea>
        
        <?php if (!empty($post['image'])): ?>
          <div style="margin:15px 0;">
            <label>Gambar Saat Ini:</label><br>
            <img src="../uploads/<?= htmlspecialchars($post['image']) ?>" width="150" style="border-radius: 4px; margin: 10px 0; border:1px solid #eee;">
          </div>
        <?php endif; ?>
        
        <label>Ganti Gambar (opsional):</label>
        <input type="file" name="image" accept=".png,.jpg,.jpeg">
        
        <button type="submit">Simpan Perubahan</button>
      </form>
      <a href="post_list.php" class="back-link">← Kembali ke Daftar Posting</a>
    </main>

    <footer>
      <p>&copy; 2025 JDI CMS. All rights reserved.</p>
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