<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$donasi = mysqli_query($koneksi, "SELECT * FROM donasi ORDER BY id_donasi DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Donasi</title>
<link rel="stylesheet" href="../css/dashboard.css">
<style>
.card {
  background:white; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.1);
  padding:20px; text-align:center; transition:0.3s;
}
.card:hover { transform:translateY(-4px); }
.grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px; }
.btn { background:linear-gradient(135deg,#5c6bc0,#64b5f6); color:white; text-decoration:none; padding:8px 15px; border-radius:6px; font-weight:600; margin:3px; display:inline-block; }
.btn:hover { opacity:0.9; }
.add-btn { display:block; width:fit-content; margin:0 auto 25px auto; background:#43a047; padding:10px 15px; border-radius:8px; color:white; text-decoration:none; font-weight:600; }
.add-btn:hover { background:#2e7d32; }
</style>
</head>
<body>

<div class="navbar">
  <div class="nav-left">
    <img src="../images/Logo2.png" class="logo" alt="logo">
    <h3>Dashboard Admin</h3>
  </div>
  <div class="nav-right">
    <a href="dashboard_admin.php">Beranda</a>
    <a href="dashboard_admin_donasi.php">Donasi</a>
    <a href="verifikasi_donasi.php">Verifikasi Donasi</a>
    <a href="../auth/logout.php" class="btn-logout">Logout</a>
  </div>
</div>

<div class="container">
  <div class="dashboard-header">
    <h2>Kelola Program Donasi</h2>
    <a href="../donasi/tambah_donasi.php" class="add-btn">+ Tambah Donasi Baru</a>
  </div>

  <div class="grid">
    <?php while($d = mysqli_fetch_assoc($donasi)): ?>
    <div class="card">
      <img src="../images/<?= $d['gambar'] ?>" alt="" style="width:100%;border-radius:8px;height:150px;object-fit:cover;">
      <h3><?= htmlspecialchars($d['judul']) ?></h3>
      <p><?= substr($d['deskripsi'],0,60) ?>...</p>
      <p><b>Terkumpul:</b> Rp<?= number_format($d['terkumpul'],0,',','.') ?> / Rp<?= number_format($d['target'],0,',','.') ?></p>
      <a href="../donasi/edit_donasi.php?id_donasi=<?= $d['id_donasi'] ?>" class="btn">Edit</a>
      <a href="../donasi/hapus_donasi.php?id_donasi=<?= $d['id_donasi'] ?>" class="btn" style="background:#e53935;">Hapus</a>
    </div>
    <?php endwhile; ?>
  </div>
</div>

</body>
</html>
