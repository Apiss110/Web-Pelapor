<?php
session_start();
include '../koneksi.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil ID user
if (!isset($_GET['id'])) {
    header("Location: user_manage.php");
    exit();
}

$id_user = intval($_GET['id']);
$user = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user=$id_user");
$data = mysqli_fetch_assoc($user);

if (!$data) {
    echo "<script>alert('Pengguna tidak ditemukan!'); window.location='user_manage.php';</script>";
    exit();
}

// Proses update
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $role = $_POST['role'];

    mysqli_query($koneksi, "UPDATE user SET nama_lengkap='$nama', email='$email', role='$role' WHERE id_user=$id_user");

    echo "<script>alert('Data pengguna berhasil diperbarui!'); window.location='user_manage.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Pengguna | Admin</title>
<link rel="stylesheet" href="../css/dashboard.css">
<style>
.container {
    max-width: 500px;
    margin: 50px auto;
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
h2 { text-align: center; margin-bottom: 20px; }
input, select {
    width: 100%;
    padding: 8px 12px;
    margin: 8px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 0.95rem;
}
button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 6px;
    background: #4682B4;
    color: #fff;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}
button:hover { background: #315f86; }
.btn-back {
    display: inline-block;
    margin-bottom: 15px;
    color: #fff;
    background: #6c757d;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
}
.btn-back:hover { background: #495057; }
</style>
</head>
<body>
<div class="container">
  <h2>Edit Pengguna</h2>
  <a href="user_manage.php" class="btn-back">← Kembali</a>

  <form method="POST">
    <label>Nama Lengkap</label>
    <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>

    <label>Role</label>
    <select name="role" required>
      <option value="user" <?= $data['role'] === 'user' ? 'selected' : '' ?>>User</option>
      <option value="admin" <?= $data['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
    </select>

    <button type="submit" name="update">Simpan Perubahan</button>
  </form>
</div>
</body>
</html>
