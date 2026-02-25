<?php
session_start();
include '../koneksi.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$laporan = mysqli_query($koneksi, "SELECT * FROM laporan WHERE id_user='$id_user' ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Saya | Pelapor</title>
<link rel="stylesheet" href="../css/dashboard.css">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f5f8fb;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 1100px;
    margin: 40px auto;
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.05);
}
h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 25px;
}
.btn-back {
    display: inline-block;
    margin-bottom: 20px;
    background: #6c757d;
    color: #fff;
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 8px;
    font-weight: 600;
    transition: 0.3s ease;
}
.btn-back:hover { background: #495057; transform: scale(1.05); }

.table-wrapper {
    overflow-x: auto;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
}
th, td {
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
    text-align: left;
    vertical-align: middle;
    white-space: nowrap;
}
th {
    background: #4682B4;
    color: #fff;
    font-size: 0.9rem;
    letter-spacing: 0.3px;
    text-transform: uppercase;
}
td {
    font-size: 0.9rem;
    color: #2c3e50;
}

/* Warna baris */
tr:nth-child(even) { background: #f9fbfd; }

/* Status label */
.status {
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 6px;
    color: #fff;
    font-size: 0.85rem;
}
.status.Menunggu { background: #f0ad4e; }
.status.Diproses { background: #5bc0de; }
.status.Selesai { background: #5cb85c; }
.status.Ditolak { background: #d9534f; }

/* Tombol */
.btn-action {
    display: inline-block;
    padding: 5px 10px;
    margin: 3px;
    border-radius: 6px;
    color: #fff;
    text-decoration: none;
    font-size: 0.8rem;
    transition: 0.3s ease;
}
.btn-edit { background: #4682B4; }
.btn-edit:hover { background: #315f86; }
.btn-hapus { background: #d9534f; }
.btn-hapus:hover { background: #a8322f; }

/* File link */
.link-file {
    color: #4682B4;
    font-weight: 600;
    text-decoration: none;
}
.link-file:hover { text-decoration: underline; color: #315f86; }

/* Responsive */
@media (max-width: 768px) {
    th, td { font-size: 0.85rem; padding: 10px; }
    .btn-action { font-size: 0.75rem; padding: 4px 8px; }
}
</style>
<script>
function confirmHapus(url) {
    if (confirm("Apakah Anda yakin ingin menghapus laporan ini?")) {
        window.location.href = url;
    }
}
</script>
</head>
<body>
<div class="container">
    <h2>Laporan Saya</h2>
    <a href="dashboard_user.php" class="btn-back">← Kembali</a>

    <div class="table-wrapper">
        <table>
            <tr>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Bukti</th>
                <th>Aksi</th>
            </tr>
            <?php if(mysqli_num_rows($laporan) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($laporan)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['tanggal'])) ?></td>
                    <td><?= htmlspecialchars($row['lokasi']) ?></td>
                    <td><span class="status <?= $row['status'] ?>"><?= $row['status'] ?></span></td>
                    <td>
                        <?php if($row['file_laporan']): ?>
                            <a href="../<?= $row['file_laporan'] ?>" target="_blank" class="link-file">Lihat File</a>
                        <?php else: ?>
                            <em>Tidak ada</em>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($row['status'] === 'Menunggu'): ?>
                            <a href="edit_laporan.php?id=<?= $row['id_laporan'] ?>" class="btn-action btn-edit">Edit</a>
                            <a href="javascript:void(0);" onclick="confirmHapus('../user/hapus_laporan.php?id=<?= $row['id_laporan'] ?>')" class="btn-action btn-hapus">Hapus</a>
                        <?php elseif($row['status'] === 'Diproses'): ?>
                            <a href="edit_laporan.php?id=<?= $row['id_laporan'] ?>" class="btn-action btn-edit">Edit</a>
                            <a href="javascript:void(0);" onclick="confirmHapus('../user/hapus_laporan.php?id=<?= $row['id_laporan'] ?>')" class="btn-action btn-hapus">Hapus</a>
                        <?php elseif($row['status'] === 'Ditolak'): ?>
                            <a href="javascript:void(0);" onclick="confirmHapus('../user/hapus_laporan.php?id=<?= $row['id_laporan'] ?>')" class="btn-action btn-hapus">Hapus</a>
                        <?php elseif($row['status'] === 'Selesai'): ?>
                            <a href="javascript:void(0);" onclick="confirmHapus('../user/hapus_laporan.php?id=<?= $row['id_laporan'] ?>')" class="btn-action btn-hapus">Hapus</a>
                        <?php else: ?>
                            <em>-</em>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding: 15px;">Belum ada laporan yang dikirim.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>
</body>
</html>
