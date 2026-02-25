<?php
session_start();
include '../koneksi.php';

// pastikan admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// ubah status laporan
if (isset($_POST['ubah_status'])) {
    $id_laporan = intval($_POST['id_laporan']);
    $status_baru = $_POST['status'];

    $allowed = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];
    if (!in_array($status_baru, $allowed)) {
        echo "<script>alert('Status tidak valid!'); window.location='kelola_laporan.php';</script>";
        exit();
    }

    mysqli_query($koneksi, "UPDATE laporan SET status='$status_baru' WHERE id_laporan=$id_laporan");
    echo "<script>alert('Status laporan berhasil diperbarui!'); window.location='kelola_laporan.php';</script>";
    exit();
}

// ambil semua laporan, pastikan format tanggal terbaru (jika pakai DATETIME)
$laporan = mysqli_query($koneksi, "SELECT * FROM laporan ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Laporan | Admin</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: #f4f8fc;
  margin: 0;
  padding: 0;
}
.container {
  max-width: 1100px;
  margin: 40px auto;
  background: #fff;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}
h2 {
  text-align: center;
  color: #2c3e50;
  margin-bottom: 25px;
}
.btn-back {
  display: inline-block;
  background: #4682B4;
  color: #fff;
  text-decoration: none;
  font-weight: 600;
  padding: 8px 15px;
  border-radius: 8px;
  margin-bottom: 20px;
  transition: 0.3s ease;
}
.btn-back:hover { background: #315f86; transform: scale(1.03); }

/* tabel */
.table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 10px;
  overflow: hidden;
  font-size: 0.9rem;
}
th, td {
  padding: 10px 12px;
  text-align: center;
  border-bottom: 1px solid #ddd;
}
th {
  background: #b0c4de;
  color: #2c3e50;
}
tr:hover { background: #eef4fb; }

/* status */
.status {
  font-weight: 600;
  padding: 4px 8px;
  border-radius: 6px;
  color: #fff;
  display: inline-block;
  font-size: 0.8rem;
}
.status.Menunggu { background: #f0ad4e; }
.status.Diproses { background: #5bc0de; }
.status.Selesai { background: #5cb85c; }
.status.Ditolak { background: #d9534f; }

/* tombol & dropdown */
select {
  padding: 6px 8px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 0.8rem;
  background: #fff;
}

.btn {
  background: #4682B4;
  color: #fff;
  border: none;
  padding: 6px 12px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 0.8rem;
  cursor: pointer;
  transition: 0.3s ease;
}
.btn:hover { background: #315f86; }

.btn-delete {
  background: transparent;
  color: #d9534f;
  border: 1px solid #d9534f;
  padding: 6px 12px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 0.8rem;
  cursor: pointer;
  transition: 0.3s ease;
}
.btn-delete:hover {
  background: #d9534f;
  color: #fff;
}

/* aksi */
.actions {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  flex-wrap: wrap;
}

/* link lihat isi */
.lihat-isi {
  color: #4682B4;
  font-weight: 600;
  text-decoration: none;
}
.lihat-isi:hover { text-decoration: underline; }

/* link lihat bukti */
.lihat-bukti {
  color: #4caf50;
  font-weight: 600;
  text-decoration: none;
}
.lihat-bukti:hover { text-decoration: underline; }

/* modal isi laporan */
.modal {
  display: none;
  position: fixed;
  z-index: 10;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);
  justify-content: center;
  align-items: center;
}
.modal-content {
  background: #fff;
  padding: 20px 25px;
  max-width: 600px;
  border-radius: 10px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  position: relative;
}
.modal-content h3 { margin-top: 0; color: #2c3e50; }
.close {
  position: absolute;
  top: 10px; right: 15px;
  font-size: 1.4rem;
  color: #333;
  cursor: pointer;
}
.close:hover { color: #d9534f; }

@media (max-width: 768px) {
  .table, th, td { font-size: 0.8rem; }
  select, .btn, .btn-delete { font-size: 0.75rem; padding: 5px 8px; }
}
</style>
</head>
<body>

<div class="container">
  <h2>Kelola Laporan Pengguna</h2>
  <a href="dashboard_admin.php" class="btn-back">← Kembali</a>

  <table class="table">
    <tr>
      <th>ID</th>
      <th>Judul</th>
      <th>Isi Laporan</th>
      <th>Bukti</th>
      <th>Pembuat</th>
      <th>Tanggal</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($laporan)): ?>
    <tr>
      <td><?= $row['id_laporan'] ?></td>
      <td><?= htmlspecialchars($row['judul']) ?></td>
      <td><a href="#" class="lihat-isi" data-isi="<?= htmlspecialchars($row['isi_laporan']) ?>">Lihat</a></td>
      <td>
        <?php if (!empty($row['file_laporan'])): ?>
          <a href="../<?= $row['file_laporan'] ?>" target="_blank" class="lihat-bukti">Lihat Bukti</a>
        <?php else: ?>
          <em>-</em>
        <?php endif; ?>
      </td>
      <td><?= htmlspecialchars($row['nama_user']) ?></td>
      <td>
        <?php
          // tampilkan jam dan tanggal yang benar
          if (!empty($row['tanggal']) && $row['tanggal'] !== '0000-00-00 00:00:00') {
              echo date('d M Y, H:i', strtotime($row['tanggal']));
          } else {
              echo '-';
          }
        ?>
      </td>
      <td><span class="status <?= $row['status'] ?>"><?= $row['status'] ?></span></td>
      <td>
        <div class="actions">
          <form method="POST" style="display:flex; gap:6px;">
            <input type="hidden" name="id_laporan" value="<?= $row['id_laporan'] ?>">
            <select name="status">
              <option value="Menunggu" <?= $row['status']=='Menunggu'?'selected':''; ?>>Menunggu</option>
              <option value="Diproses" <?= $row['status']=='Diproses'?'selected':''; ?>>Diproses</option>
              <option value="Selesai" <?= $row['status']=='Selesai'?'selected':''; ?>>Selesai</option>
              <option value="Ditolak" <?= $row['status']=='Ditolak'?'selected':''; ?>>Ditolak</option>
            </select>
            <button type="submit" name="ubah_status" class="btn">Simpan</button>
          </form>
          <a href="../user/hapus_laporan.php?id=<?= $row['id_laporan'] ?>" 
             class="btn-delete" 
             onclick="return confirm('Yakin ingin menghapus laporan ini?');">Hapus</a>
        </div>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<!-- modal isi laporan -->
<div id="modal" class="modal">
  <div class="modal-content">
    <span class="close" id="closeModal">&times;</span>
    <h3>Isi Laporan Lengkap</h3>
    <p id="modal-text"></p>
  </div>
</div>

<script>
const modal = document.getElementById('modal');
const modalText = document.getElementById('modal-text');
const closeModal = document.getElementById('closeModal');
const isiLinks = document.querySelectorAll('.lihat-isi');

isiLinks.forEach(link => {
  link.addEventListener('click', function(e) {
    e.preventDefault();
    modalText.textContent = this.dataset.isi;
    modal.style.display = 'flex';
  });
});
closeModal.addEventListener('click', () => modal.style.display = 'none');
window.addEventListener('click', e => { if (e.target == modal) modal.style.display = 'none'; });
</script>

</body>
</html>
