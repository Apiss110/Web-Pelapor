<?php
session_start();
include '../koneksi.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil semua pengguna
$users = mysqli_query($koneksi, "SELECT * FROM user ORDER BY nama_lengkap ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Pengguna | Admin</title>
<link rel="stylesheet" href="../css/dashboard.css">
<style>
/* Container */
.container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 0 20px;
}

/* Header */
.container h2 {
    text-align: center;
    font-size: 1.8rem;
    color: #2c3e50;
    margin-bottom: 15px;
}

/* Tombol Kembali */
.btn-back {
    display: inline-block;
    background: #4682B4; /* biru */
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    padding: 8px 15px;
    border-radius: 8px;
    margin-bottom: 15px;
    transition: 0.3s ease;
}

.btn-back:hover {
    background: #315f86;
    transform: scale(1.03);
}

/* Tabel User */
table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

th, td {
    padding: 12px 15px;
    text-align: center;
    font-size: 0.95rem;
}

th {
    background: #B0C4DE; /* LightSteelBlue */
    color: #2c3e50;
    font-weight: 600;
}

tr:nth-child(even) {
    background: #f5f7fa;
}

tr:hover {
    background: #d1e0f0;
    transition: 0.3s ease;
}

/* Tombol Edit/Hapus */
.btn {
    padding: 6px 12px;
    background: #4682B4;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    margin: 2px;
    transition: all 0.3s ease;
}

.btn:hover {
    background: #315f86;
    transform: scale(1.05);
}

.btn-delete {
    padding: 6px 12px;
    background: #e53935;
    color: #fff;
    border-radius: 6px;
    font-weight: 500;
    margin: 2px;
    transition: all 0.3s ease;
}

.btn-delete:hover {
    background: #c62828;
    transform: scale(1.05);
}

/* Responsif */
@media (max-width: 768px) {
    table, th, td {
        font-size: 0.85rem;
        padding: 8px 10px;
    }

    .btn, .btn-delete, .btn-back {
        padding: 5px 8px;
        font-size: 0.85rem;
    }
}
</style>
</head>
<body>
<div class="container">
  <h2>Manajemen Pengguna</h2>

  <a href="dashboard_admin.php" class="btn-back">← Kembali</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Email</th>
      <th>Role</th>
      <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($users)): ?>
    <tr>
      <td><?= $row['id_user'] ?></td>
      <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= $row['role'] ?></td>
      <td>
        <a href="edit_user.php?id=<?= $row['id_user'] ?>" class="btn">Edit</a>
        <a href="hapus_user.php?id=<?= $row['id_user'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus pengguna ini?');">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
