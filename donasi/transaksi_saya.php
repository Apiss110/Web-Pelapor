<?php
session_start();
include '../koneksi.php';

// Pastikan user login dan berperan sebagai user
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}

$id_user = intval($_SESSION['id_user']);

// Ambil semua transaksi donasi berdasarkan id_user (bukan email)
$query = "
    SELECT t.*, d.judul 
    FROM transaksi_donasi t
    JOIN donasi d ON t.id_donasi = d.id_donasi
    WHERE t.id_user = '$id_user'
    ORDER BY t.tanggal DESC
";
$transaksi = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transaksi Saya | PELAPOR</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: #f4f7fb;
  margin: 0;
  padding: 0;
}
.container {
  max-width: 1100px;
  margin: 40px auto;
  background: #fff;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}
h2 {
  text-align: center;
  color: #2c3e50;
  margin-bottom: 20px;
}
.btn-back {
  display: inline-block;
  background: #6c757d;
  color: #fff;
  text-decoration: none;
  padding: 8px 15px;
  border-radius: 8px;
  font-weight: 600;
  margin-bottom: 18px;
  transition: all 0.3s ease;
}
.btn-back:hover {
  background: #495057;
  transform: scale(1.03);
}

/* Tabel */
.table {
  width: 100%;
  border-collapse: collapse;
  overflow: hidden;
  border-radius: 10px;
}
th, td {
  padding: 12px 14px;
  text-align: left;
  border-bottom: 1px solid #eee;
  font-size: 0.95rem;
}
th {
  background: #4682B4;
  color: #fff;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}
tr:hover {
  background: #f1f6fb;
}

/* Status */
.status {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 0.85rem;
}
.status_Pending, .status_Menunggu_Bukti { background: #fff3cd; color: #856404; }
.status_Menunggu_Konfirmasi { background: #d1ecf1; color: #0c5460; }
.status_Diterima { background: #d4edda; color: #155724; }
.status_Ditolak { background: #f8d7da; color: #721c24; }

/* Tombol */
.btn {
  background: #4682B4;
  color: #fff;
  padding: 6px 12px;
  border-radius: 6px;
  text-decoration: none;
  font-size: 0.9rem;
  font-weight: 600;
  display: inline-block;
  transition: all 0.3s ease;
}
.btn:hover {
  background: #315f86;
  transform: scale(1.05);
}

/* Link Bukti */
.link-bukti {
  color: #4682B4;
  font-weight: 600;
  text-decoration: none;
}
.link-bukti:hover {
  text-decoration: underline;
  color: #315f86;
}

/* Responsive */
@media (max-width: 768px) {
  .table, th, td { font-size: 0.85rem; }
  th, td { padding: 10px; }
}
</style>
</head>
<body>

<div class="container">
  <h2>Riwayat Transaksi Donasi</h2>
  <a href="../donasi/donasi.php" class="btn-back">← Kembali</a>

  <table class="table">
    <tr>
      <th>No</th>
      <th>Program Donasi</th>
      <th>Nominal</th>
      <th>Status</th>
      <th>Bukti Pembayaran</th>
      <th>Tanggal</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    if (mysqli_num_rows($transaksi) > 0) {
        while ($row = mysqli_fetch_assoc($transaksi)) {
            $statusClass = 'status_' . str_replace(' ', '_', $row['status']);
            $tanggal_display = (!empty($row['tanggal']) && $row['tanggal'] !== '0000-00-00 00:00:00')
                ? date('d M Y, H:i', strtotime($row['tanggal']))
                : '-';

            echo "<tr>
              <td>{$no}</td>
              <td>" . htmlspecialchars($row['judul']) . "</td>
              <td>Rp" . number_format($row['nominal'], 0, ',', '.') . "</td>
              <td><span class='status {$statusClass}'>" . htmlspecialchars($row['status']) . "</span></td>
              <td>";

            // Bukti pembayaran
            if (!empty($row['bukti_pembayaran'])) {
                $path = '../' . htmlspecialchars($row['bukti_pembayaran']);
                echo "<a href='{$path}' target='_blank' class='link-bukti'>Lihat Bukti</a>";
            } else {
                echo "<em>Belum diunggah</em>";
            }

            echo "</td>
              <td>{$tanggal_display}</td>
              <td>";

            // Aksi
            $hasBukti = !empty($row['bukti_pembayaran']);
            if (!$hasBukti) {
                echo "<a href='upload_bukti.php?id_transaksi=" . intval($row['id_transaksi']) . "' class='btn'>Upload Bukti</a>";
            } else {
                if ($row['status'] === 'Menunggu Konfirmasi') {
                    echo "<em>Menunggu Konfirmasi</em>";
                } elseif ($row['status'] === 'Diterima') {
                    echo "<em>✔ Selesai</em>";
                } elseif ($row['status'] === 'Ditolak') {
                    echo "<em style='color:#c0392b;'>✖ Ditolak</em>";
                }
            }

            echo "</td></tr>";
            $no++;
        }
    } else {
        echo "<tr><td colspan='7' style='text-align:center; padding:15px;'>Belum ada transaksi donasi.</td></tr>";
    }
    ?>
  </table>
</div>

</body>
</html>
