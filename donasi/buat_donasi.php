<?php
session_start();
include '../koneksi.php';

// Pastikan user login
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}

// Cek ID Donasi
$id_donasi = isset($_GET['id_donasi']) ? intval($_GET['id_donasi']) : null;
$donasi = null;

if ($id_donasi) {
    $result = mysqli_query($koneksi, "SELECT * FROM donasi WHERE id_donasi='$id_donasi'");
    if ($result && mysqli_num_rows($result) > 0) {
        $donasi = mysqli_fetch_assoc($result);
    } else {
        die("<h3 style='text-align:center;color:red;'>Donasi tidak ditemukan! <a href='donasi.php'>Kembali</a></h3>");
    }
} else {
    die("<h3 style='text-align:center;color:red;'>ID donasi tidak valid! <a href='donasi.php'>Kembali</a></h3>");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buat Donasi - <?= htmlspecialchars($donasi['judul']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --primary: #B0C4DE; /* LightSteelBlue */
  --primary-dark: #8ea6c6;
  --text-dark: #2c3e50;
  --text-light: #555;
  --bg: #f4f6fa;
}

/* Body */
body {
  font-family: 'Poppins', sans-serif;
  background: var(--bg);
  margin: 0;
  padding: 0;
}

/* Navbar */
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: var(--primary);
  color: #fff;
  padding: 12px 40px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}
.navbar .nav-left {
  display: flex;
  align-items: center;
  gap: 12px;
}
.navbar .logo {
  width: 40px;
  height: 40px;
}
.navbar h3 {
  font-size: 1.1rem;
  font-weight: 600;
  margin: 0;
}
.navbar .nav-right a {
  color: white;
  text-decoration: none;
  margin-left: 20px;
  font-weight: 500;
  transition: 0.3s ease;
}
.navbar .nav-right a:hover {
  text-decoration: underline;
}
.btn-logout {
  background: #dc3545;
  padding: 6px 12px;
  border-radius: 6px;
  color: #fff !important;
  transition: 0.3s;
}
.btn-logout:hover {
  background: #b52a34;
}

/* Container */
.container {
  max-width: 900px;
  margin: 50px auto;
  padding: 0 20px;
}

/* Card */
.form-card {
  background: white;
  border-radius: 12px;
  box-shadow: 0 6px 15px rgba(0,0,0,0.08);
  padding: 25px;
}
.form-card img {
  width: 100%;
  max-height: 300px;
  border-radius: 10px;
  object-fit: cover;
  margin-bottom: 15px;
}
.form-card h2 {
  color: var(--text-dark);
  margin-bottom: 10px;
}
.form-card p {
  color: var(--text-light);
  line-height: 1.6;
  margin-bottom: 20px;
}

/* Form */
label {
  display: block;
  font-weight: 600;
  margin-bottom: 6px;
  color: var(--text-dark);
}
input, select {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 8px;
  margin-bottom: 16px;
  font-size: 0.95rem;
}
input:focus, select:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 2px rgba(176,196,222,0.3);
}

/* Button utama */
button {
  width: 100%;
  padding: 12px;
  background: var(--primary);
  color: white;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  transition: 0.3s ease;
}
button:hover {
  background: var(--primary-dark);
  transform: scale(1.02);
}

/* Tombol kembali */
.btn-back {
  display: inline-block;
  margin-top: 15px;
  background: #6c757d;
  color: #fff;
  text-decoration: none;
  padding: 8px 15px;
  border-radius: 8px;
  font-weight: 500;
  transition: 0.3s ease;
}
.btn-back:hover {
  background: #495057;
  transform: scale(1.05);
}

/* Responsif */
@media (max-width: 768px) {
  .navbar { flex-direction: column; text-align: center; }
  .nav-right { margin-top: 8px; }
  .container { margin-top: 30px; }
}
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <div class="nav-left">
    <img src="../images/logo2bg.png" class="logo" alt="logo">
    <h3>Dashboard User</h3>
  </div>
  <div class="nav-right">
    <a href="../user/dashboard_user.php">Beranda</a>
    <a href="donasi.php">Donasi</a>
    <a href="../donasi/transaksi_saya.php">Transaksi</a>
    <a href="../auth/logout.php" class="btn-logout">Logout</a>
  </div>
</div>

<!-- Konten -->
<div class="container">
  <div class="form-card">
    <img src="../images/<?= htmlspecialchars($donasi['gambar']) ?>" alt="Donasi">
    <h2><?= htmlspecialchars($donasi['judul']) ?></h2>
    <p><?= nl2br(htmlspecialchars($donasi['deskripsi'])) ?></p>

    <form action="../donasi/proses_donasi.php" method="POST">
      <input type="hidden" name="id_donasi" value="<?= intval($donasi['id_donasi']) ?>">

      <label>Nominal Donasi (Rp)</label>
      <input type="number" name="nominal" min="1000" required placeholder="Masukkan nominal donasi">

      <label>Metode Pembayaran</label>
      <select name="metode" required>
        <option value="">-- Pilih Metode --</option>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="E-Wallet">E-Wallet</option>
        <option value="QRIS">QRIS</option>
      </select>

      <button type="submit">Kirim Donasi</button>
    </form>

    <a href="donasi.php" class="btn-back">← Kembali</a>
  </div>
</div>

</body>
</html>
