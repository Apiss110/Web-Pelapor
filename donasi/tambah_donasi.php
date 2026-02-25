<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $target = $_POST['target'];
    $gambar = $_FILES['gambar']['name'];

    if ($gambar) {
        $path = "../images/" . basename($gambar);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $path);
    }

    mysqli_query($koneksi, "INSERT INTO donasi (judul, deskripsi, target, terkumpul, gambar) 
                            VALUES ('$judul', '$deskripsi', '$target', 0, '$gambar')");
    header("Location: ../admin/dashboard_admin_donasi.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Donasi</title>
<link rel="stylesheet" href="../css/dashboard.css">
<style>
.form-container {
    background:white;
    border-radius:12px;
    padding:25px;
    max-width:600px;
    margin:40px auto;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
}
input, textarea {
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:6px;
}
button {
    background:linear-gradient(135deg,#5c6bc0,#64b5f6);
    color:white;
    padding:10px 15px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
}
button:hover { opacity:0.9; }
</style>
</head>
<body>

<div class="form-container">
  <h2>Tambah Donasi</h2>
  <form method="POST" enctype="multipart/form-data">
    <label>Judul Donasi</label>
    <input type="text" name="judul" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="5" required></textarea>

    <label>Target Donasi (Rp)</label>
    <input type="number" name="target" required>

    <label>Gambar Donasi</label>
    <input type="file" name="gambar" accept="image/*" required>

    <button type="submit">Simpan</button>
  </form>
</div>

</body>
</html>
