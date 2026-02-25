<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}
include '../koneksi.php';
$donasi = mysqli_query($koneksi, "SELECT * FROM donasi ORDER BY tanggal_dibuat DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Program Donasi | Dashboard Pengguna</title>
<style>
/* ===== Warna & Tema Utama ===== */
:root {
  --utama: #B0C4DE;
  --gelap: #5A6A85;
  --putih: #ffffff;
  --abu: #f5f6fa;
  --teks: #333;
}

/* ===== Reset Dasar ===== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

/* ===== Navbar ===== */
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: var(--utama);
  color: var(--putih);
  padding: 12px 60px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.nav-left {
  display: flex;
  align-items: center;
  gap: 10px;
}
.nav-left img {
  width: 40px;
  height: 40px;
}
.nav-left h3 {
  font-size: 20px;
  font-weight: 600;
}
.nav-right a {
  color: var(--putih);
  margin-left: 20px;
  text-decoration: none;
  font-weight: 500;
  transition: 0.3s;
}
.nav-right a:hover {
  text-decoration: underline;
}
.btn-logout {
  background: #5A6A85;
  padding: 6px 14px;
  border-radius: 8px;
}

/* ===== Container ===== */
.container {
  padding: 40px 60px;
  background: var(--abu);
  min-height: 100vh;
}

/* ===== Judul ===== */
.container h2 {
  text-align: center;
  color: var(--gelap);
  margin-bottom: 30px;
  font-size: 28px;
}

/* ===== Grid Donasi ===== */
.donasi-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
  gap: 25px;
}

/* ===== Card Donasi ===== */
.card {
  background: var(--putih);
  border-radius: 14px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  overflow: hidden;
  transition: transform .25s ease, box-shadow .25s ease;
}
.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}
.card img {
  width: 100%;
  height: 190px;
  object-fit: cover;
}
.card-content {
  padding: 18px;
  text-align: center;
}
.card-content h3 {
  color: var(--gelap);
  font-size: 20px;
  margin-bottom: 10px;
}
.card-content p {
  color: #555;
  font-size: 14px;
  margin-bottom: 12px;
}

/* ===== Progress Bar ===== */
.progress-bar {
  background: #e0e6f1;
  border-radius: 10px;
  height: 10px;
  overflow: hidden;
  margin: 8px 0;
}
.progress {
  background: linear-gradient(135deg, var(--utama), #6c8dbf);
  height: 100%;
}

/* ===== Button ===== */
.btn {
  display: inline-block;
  background: var(--utama);
  color: var(--putih);
  padding: 8px 18px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  margin-top: 8px;
  transition: .3s;
}
.btn:hover {
  background: #6c8dbf;
}

/* ===== Responsif ===== */
@media (max-width: 600px) {
  .navbar { flex-direction: column; gap: 10px; padding: 16px; }
  .container { padding: 20px; }
  .nav-right a { margin: 5px; }
}
</style>
</head>
<body>

<div class="navbar">
  <div class="nav-left">
    <img src="../images/logo2bg.png" alt="Logo">
    <h3>Dashboard Pengguna</h3>
  </div>
  <div class="nav-right">
    <a href="../user/dashboard_user.php">Beranda</a>
    <a href="donasi.php">Donasi</a>
    <a href="transaksi_saya.php">Transaksi</a>
    <a href="../auth/logout.php" class="btn-logout">Logout</a>
  </div>
</div>

<div class="container">
  <h2>Program Donasi</h2>
  <div class="donasi-grid">
    <?php while($row = mysqli_fetch_assoc($donasi)) { 
      $progress = ($row['target'] > 0) ? ($row['terkumpul'] / $row['target']) * 100 : 0;
    ?>
      <div class="card">
        <img src="../images/<?= $row['gambar'] ?>" alt="Gambar Donasi">
        <div class="card-content">
          <h3><?= htmlspecialchars($row['judul']) ?></h3>
          <p><?= htmlspecialchars(substr($row['deskripsi'], 0, 90)) ?>...</p>
          <div class="progress-bar">
            <div class="progress" style="width:<?= $progress ?>%"></div>
          </div>
          <p><strong>Terkumpul:</strong> Rp<?= number_format($row['terkumpul'], 0, ',', '.') ?> / Rp<?= number_format($row['target'], 0, ',', '.') ?></p>
          <a href="../donasi/buat_donasi.php?id_donasi=<?= $row['id_donasi'] ?>" class="btn">Donasi Sekarang</a>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

</body>
</html>
