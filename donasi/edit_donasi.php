<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id_donasi'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM donasi WHERE id_donasi='$id'"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $target = $_POST['target'];
    $gambar = $_FILES['gambar']['name'];

    if ($gambar) {
        $path = "../images/" . basename($gambar);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $path);
        mysqli_query($koneksi, "UPDATE donasi SET judul='$judul', deskripsi='$deskripsi', target='$target', gambar='$gambar' WHERE id_donasi='$id'");
    } else {
        mysqli_query($koneksi, "UPDATE donasi SET judul='$judul', deskripsi='$deskripsi', target='$target' WHERE id_donasi='$id'");
    }

    header("Location: ../admin/dashboard_admin_donasi.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Donasi</title>
<link rel="stylesheet" href="../css/edit_donasi.css">
</head>
<body>

<div class="form-container">
  <h2>Edit Donasi</h2>
  <form method="POST" enctype="multipart/form-data">
    <label>Judul Donasi</label>
    <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="5" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>

    <label>Target Donasi (Rp)</label>
    <input type="number" name="target" value="<?= $data['target'] ?>" required>

    <label>Gambar Donasi (Kosongkan jika tidak diganti)</label>
    <input type="file" name="gambar" accept="image/*">

    <button type="submit">Update</button>
  </form>
</div>

</body>
</html>
