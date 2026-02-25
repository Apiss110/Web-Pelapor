<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

/* ==========================
   PERBAIKAN QUERY MENGGUNAKAN id_user
   ========================== */
$total_laporan = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM laporan WHERE id_user = $id_user"
))['total'] ?? 0;

$laporan_selesai = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM laporan WHERE id_user = $id_user AND status='Selesai'"
))['total'] ?? 0;

$laporan_menunggu = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM laporan WHERE id_user = $id_user AND status='Menunggu'"
))['total'] ?? 0;

$total_donasi = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT SUM(nominal) AS total FROM transaksi_donasi WHERE id_user = $id_user AND status='Diterima'"
))['total'] ?? 0;

$laporan_terbaru = mysqli_query(
    $koneksi,
    "SELECT * FROM laporan WHERE id_user = $id_user ORDER BY tanggal DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard User | Pelapor</title>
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
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: #fff;
    padding: 25px 20px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
    text-align: center;
    transition: transform 0.3s ease;
}
.card:hover { transform: translateY(-5px); }

.card h3 { margin-bottom: 15px; color: #4682B4; }
.card p { font-size: 1.6rem; font-weight: 700; color: #2c3e50; }

.table-container { 
    background: #fff; padding: 20px; border-radius: 12px; 
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}
.table-container table { width: 100%; border-collapse: collapse; }
.table-container th, .table-container td { padding: 10px; text-align: center; border-bottom: 1px solid #ddd; }
.table-container th { background: #f1f1f1; color: #4682B4; }

.btn {
    display: inline-block;
    background: #4682B4;
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    padding: 8px 15px;
    border-radius: 8px;
    transition: 0.3s ease;
}
.btn:hover { background: #315f86; transform: scale(1.03); }

.btn-back {
    display: inline-block;
    margin-bottom: 20px;
    background: #6c757d;
    color: #fff;
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 8px;
}
.btn-back:hover { background: #495057; }
</style>
</head>
<body>
<div class="container">
    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?></h2>
    <a href="dashboard_user.php" class="btn-back">← Kembali</a>

    <div class="grid">
        <div class="card">
            <h3>Total Laporan</h3>
            <p><?= $total_laporan ?></p>
        </div>
        <div class="card">
            <h3>Laporan Selesai</h3>
            <p><?= $laporan_selesai ?></p>
        </div>
        <div class="card">
            <h3>Laporan Menunggu</h3>
            <p><?= $laporan_menunggu ?></p>
        </div>
        <div class="card">
            <h3>Total Donasi</h3>
            <p>Rp<?= number_format($total_donasi,0,',','.') ?></p>
        </div>
    </div>

    <div class="table-container">
        <h3>Laporan Terbaru</h3>
        <table>
            <tr>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($laporan_terbaru)): ?>
            <tr>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= $row['tanggal'] ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <a href="lihat_laporan.php" class="btn" style="margin-top: 15px; display: inline-block;">
            Lihat Semua Laporan
        </a>
    </div>
</div>
</body>
</html>
