<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Hitung statistik
$total_users = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM user"))['total'] ?? 0;
$total_laporan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM laporan"))['total'] ?? 0;
$laporan_selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM laporan WHERE status='Selesai'"))['total'] ?? 0;
$total_donasi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(terkumpul) AS total FROM donasi"))['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Statistik Sistem | Admin</title>
<link rel="stylesheet" href="../css/dashboard.css">
<style>
.container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 0 20px;
}
h2 { text-align: center; margin-bottom: 25px; color: #2c3e50; }

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: #fff;
    padding: 25px 20px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    margin-bottom: 15px;
    font-size: 1.2rem;
    color: #4682B4;
}

.card p {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2c3e50;
}

.btn-back {
    display: inline-block;
    margin-bottom: 20px;
    background: #4682B4;
    color: #fff;
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 8px;
    transition: 0.3s ease;
}
.btn-back:hover { background: #315f86; transform: scale(1.03); }

@media (max-width: 768px) {
    .card p { font-size: 1.5rem; }
    .card h3 { font-size: 1.1rem; }
}
</style>
</head>
<body>
<div class="container">
  <h2>Statistik Sistem</h2>
  <a href="dashboard_admin.php" class="btn-back">← Kembali</a>

  <div class="grid">
    <div class="card">
      <h3>Total Pengguna</h3>
      <p><?= $total_users ?></p>
    </div>

    <div class="card">
      <h3>Total Laporan</h3>
      <p><?= $total_laporan ?></p>
    </div>

    <div class="card">
      <h3>Laporan Selesai</h3>
      <p><?= $laporan_selesai ?></p>
    </div>

    <div class="card">
      <h3>Total Donasi Terkumpul</h3>
      <p>Rp<?= number_format($total_donasi,0,',','.') ?></p>
    </div>
  </div>
</div>
</body>
</html>
