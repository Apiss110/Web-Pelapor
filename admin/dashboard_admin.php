<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin | Pelapor</title>
  <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="nav-left">
      <img src="../images/Logo2.png" alt="Logo" class="logo">
      <h2>Dashboard Admin</h2>
    </div>
    <div class="nav-right">
      <span>Halo, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
      <a href="../auth/logout.php" class="btn-logout">Logout</a>
    </div>
  </nav>

  <!-- Container -->
  <div class="container">
    <div class="dashboard-header">
      <h1>Selamat Datang, Admin!</h1>
      <p>Kelola seluruh laporan dan pengguna melalui panel ini.</p>
    </div>

    <div class="admin-panel">
      <div class="card">
        <h3>Kelola Laporan</h3>
        <p>Lihat, verifikasi, dan tangani semua laporan pengguna.</p>
        <a href="kelola_laporan.php" class="btn">Buka</a>
      </div>

      <div class="card">
        <h3>Manajemen Pengguna</h3>
        <p>Tambah, ubah, atau hapus akun pengguna.</p>
        <a href="user_manage.php" class="btn">Kelola</a>
      </div>

      <div class="card">
        <h3>Statistik Sistem</h3>
        <p>Pantau jumlah laporan aktif, selesai, dan pengguna baru.</p>
        <a href="statistik.php" class="btn">Lihat Statistik</a>
      </div>
      
      <div class="card">
        <h3>Kelola Donasi</h3>
        <p>Pantau dan kelola donasi yang masuk dari para pengguna.</p>
        <a href="../admin/dashboard_admin_donasi.php" class="btn">Lihat Donasi</a>
      </div>
    </div>
  </div>
</body>
</html>
