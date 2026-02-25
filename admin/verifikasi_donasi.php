<?php
session_start();
include '../koneksi.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Proses verifikasi donasi
if (isset($_POST['verifikasi'])) {
    $id = intval($_POST['id_transaksi']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    // Pastikan status valid
    if (!in_array($status, ['Diterima', 'Ditolak'])) {
        echo "<script>alert('Status tidak valid!'); window.history.back();</script>";
        exit();
    }

    // Ambil data transaksi terkait
    $ambil = mysqli_query($koneksi, "SELECT id_donasi, nominal FROM transaksi_donasi WHERE id_transaksi = $id");
    $trans = mysqli_fetch_assoc($ambil);

    if (!$trans) {
        echo "<script>alert('Data transaksi tidak ditemukan!'); window.history.back();</script>";
        exit();
    }

    // Update status transaksi
    mysqli_query($koneksi, "UPDATE transaksi_donasi SET status = '$status' WHERE id_transaksi = $id");

    // Jika diterima → tambahkan nominal ke donasi
    if ($status === 'Diterima') {
        $id_donasi = intval($trans['id_donasi']);
        $nominal = intval($trans['nominal']);
        mysqli_query($koneksi, "UPDATE donasi SET terkumpul = terkumpul + $nominal WHERE id_donasi = $id_donasi");
    }

    echo "<script>alert('Status transaksi berhasil diperbarui!'); window.location='../admin/verifikasi_donasi.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Verifikasi Donasi</title>
<link rel="stylesheet" href="../css/verifikasi_donasi.css">
<style>
/* Styling tambahan agar link bukti & tombol lebih rapi */
.link-bukti {
    color: #4682B4;
    font-weight: 600;
    text-decoration: none;
}
.link-bukti:hover {
    text-decoration: underline;
    color: #315f86;
}
.btn-delete {
    background: #dc3545;
    color: #fff;
    border: none;
    padding: 6px 10px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
}
.btn-delete:hover {
    background: #a71d2a;
}
.btn-save {
    background: #4682B4;
    color: #fff;
    border: none;
    padding: 6px 10px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
}
.btn-save:hover {
    background: #315f86;
}
select {
    padding: 4px 6px;
    border-radius: 5px;
}
</style>
</head>
<body>
<div class="container">
  <h2>Verifikasi Pembayaran Donasi</h2>

  <a href="../admin/dashboard_admin_donasi.php" class="btn-back">← Kembali</a>

  <table>
    <tr>
      <th>ID Transaksi</th>
      <th>Judul Donasi</th>
      <th>Email Donatur</th>
      <th>Nominal</th>
      <th>Status</th>
      <th>Bukti Pembayaran</th>
      <th>Aksi</th>
    </tr>

    <?php
    // Ambil data transaksi donasi + user + donasi
    $result = mysqli_query($koneksi, "
        SELECT t.*, d.judul, u.email 
        FROM transaksi_donasi t
        JOIN donasi d ON t.id_donasi = d.id_donasi
        JOIN user u ON t.id_user = u.id_user
        ORDER BY t.tanggal DESC
    ");

    if (mysqli_num_rows($result) > 0):
        while ($row = mysqli_fetch_assoc($result)):
    ?>
      <tr>
        <td><?= $row['id_transaksi'] ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td>Rp<?= number_format($row['nominal'], 0, ',', '.') ?></td>
        <td><?= htmlspecialchars($row['status']) ?></td>
        <td>
          <?php if (!empty($row['bukti_pembayaran'])):
              $path = "../" . $row['bukti_pembayaran']; ?>
              <a href="<?= $path ?>" target="_blank" class="link-bukti">Lihat Bukti</a>
          <?php else: ?>
              <em>Belum diunggah</em>
          <?php endif; ?>
        </td>
        <td>
          <?php if ($row['status'] === 'Menunggu Konfirmasi' || $row['status'] === 'Pending'): ?>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="id_transaksi" value="<?= $row['id_transaksi'] ?>">
              <select name="status" required>
                <option value="">Pilih</option>
                <option value="Diterima">Diterima</option>
                <option value="Ditolak">Ditolak</option>
              </select>
              <button type="submit" name="verifikasi" class="btn-save">Simpan</button>
            </form>
          <?php else: ?>
            <em>Selesai</em>
            <form method="POST" action="../donasi/hapus_transaksi.php" style="display:inline;">
              <input type="hidden" name="id_transaksi" value="<?= $row['id_transaksi'] ?>">
              <button type="submit" class="btn-delete" onclick="return confirm('Yakin ingin menghapus transaksi ini?');">Hapus</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php
        endwhile;
    else:
        echo "<tr><td colspan='7' style='text-align:center; padding:15px;'>Belum ada transaksi donasi.</td></tr>";
    endif;
    ?>
  </table>
</div>
</body>
</html>
