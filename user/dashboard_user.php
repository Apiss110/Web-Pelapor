<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil foto profil user
$email = $_SESSION['email'];
$user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT foto_profil FROM user WHERE email='$email'"));
$foto = !empty($user['foto_profil']) ? "../" . $user['foto_profil'] : "../uploads/default.png";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Pengguna | Pelapor</title>
  <link rel="stylesheet" href="../css/dashboard.css">
  <style>
/* --- Navbar --- */
.navbar {
    background: #f0f8ff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 30px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
.nav-left {
    display: flex;
    align-items: center;
    gap: 10px;
}
.nav-left .logo {
    height: 45px;
}
.nav-right {
    display: flex;
    align-items: center;
    gap: 15px;
    font-family: 'Poppins', sans-serif;
    font-size: 0.95rem;
    color: #333;
}
.nav-right span {
    display: flex;
    align-items: center;
    gap: 10px;
}
.nav-right img.profile-pic {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #4682B4;
}
.btn-logout {
    background: #e74c3c;
    color: #fff;
    padding: 6px 14px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s ease;
}
.btn-logout:hover {
    background: #c0392b;
    transform: scale(1.05);
}

/* --- Container --- */
.container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 0 20px;
}

/* Header */
.dashboard-header {
    text-align: center;
    margin-bottom: 30px;
}
.dashboard-header h1 {
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 10px;
}
.dashboard-header p {
    font-size: 1rem;
    color: #555;
}

/* Grid User Panel */
.user-panel {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

/* Card */
.card {
    background: #fff;
    padding: 25px 20px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}
.card h3 {
    margin-bottom: 15px;
    font-size: 1.2rem;
    color: #4682B4;
}
.card p {
    font-size: 0.95rem;
    color: #555;
    margin-bottom: 15px;
}

/* Button */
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
.btn:hover {
    background: #315f86;
    transform: scale(1.05);
}

/* Responsif */
@media (max-width: 768px) {
    .nav-right span { font-size: 0.85rem; }
    .nav-right img.profile-pic { width: 32px; height: 32px; }
    .card h3 { font-size: 1.1rem; }
    .card p { font-size: 0.9rem; }
    .btn { padding: 6px 12px; font-size: 0.9rem; }
}
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="nav-left">
      <img src="../images/Logo2bg.png" alt="Logo" class="logo">
      <h2>Dashboard Pengguna</h2>
    </div>
    <div class="nav-right">
      <span>
        <img src="<?= $foto ?>" alt="Foto Profil" class="profile-pic">
        Hai, <?= htmlspecialchars($_SESSION['nama_lengkap']); ?>
      </span>
      <a href="../auth/logout.php" class="btn-logout">Logout</a>
    </div>
  </nav>

  <!-- Container -->
  <div class="container">
    <div class="dashboard-header">
        <h1>Selamat Datang di Sistem Pelapor</h1>
        <p>Kirim laporan baru atau pantau laporan yang sudah kamu buat.</p>
    </div>

    <div class="user-panel">
        <div class="card">
            <h3>Buat Laporan</h3>
            <p>Laporkan masalah atau kejadian dengan mudah dan cepat.</p>
            <a href="buat_laporan.php" class="btn">Mulai Lapor</a>
        </div>

        <div class="card">
            <h3>Laporan Saya</h3>
            <p>Lihat semua laporan yang telah kamu kirimkan.</p>
            <a href="laporan_saya.php" class="btn">Lihat</a>
        </div>

        <div class="card">
            <h3>Profil Saya</h3>
            <p>Perbarui data pribadi atau ubah kata sandi akunmu.</p>
            <a href="profil.php" class="btn">Edit Profil</a>
        </div>

        <div class="card">
            <h3>Donasi</h3>
            <p>Ikut berkontribusi dengan berdonasi untuk mendukung program.</p>
            <a href="../donasi/donasi.php" class="btn">Buka Donasi</a>
        </div>
    </div>
  </div>

</body>
</html>
