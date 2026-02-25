<?php
session_start();
include '../koneksi.php';

// Pastikan user login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user='$id_user'");
$user = mysqli_fetch_assoc($query);

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email_baru = strtolower(trim(mysqli_real_escape_string($koneksi, $_POST['email'])));
    $password_baru = $_POST['password_baru'];

    // Cek apakah email sudah digunakan user lain
    $cek_email = mysqli_query($koneksi, "
        SELECT id_user FROM user 
        WHERE email='$email_baru' AND id_user != '$id_user'
    ");

    if (mysqli_num_rows($cek_email) > 0) {
        echo "<script>alert('Email sudah digunakan oleh pengguna lain!'); window.location='profil.php';</script>";
        exit();
    }

    // Update data user
    if (!empty($password_baru)) {
        $hashed = password_hash($password_baru, PASSWORD_DEFAULT);
        $update = "
            UPDATE user 
            SET nama_lengkap='$nama', email='$email_baru', password='$hashed' 
            WHERE id_user='$id_user'
        ";
    } else {
        $update = "
            UPDATE user 
            SET nama_lengkap='$nama', email='$email_baru'
            WHERE id_user='$id_user'
        ";
    }

    if (mysqli_query($koneksi, $update)) {

        // Update nama_user di tabel laporan
        mysqli_query($koneksi, "
            UPDATE laporan 
            SET nama_user='$nama'
            WHERE id_user='$id_user'
        ");

        // Update session
        $_SESSION['nama_lengkap'] = $nama;
        $_SESSION['email'] = $email_baru;

        echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui profil!'); window.location='profil.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Saya | Dashboard User</title>
<style>
body { font-family: 'Poppins', sans-serif; background: #f4f7fb; margin: 0; padding: 0; } .navbar { background: LightSteelBlue; color: #fff; display: flex; justify-content: space-between; align-items: center; padding: 15px 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); } .navbar .nav-left { display: flex; align-items: center; gap: 10px; } .navbar .nav-left img { height: 40px; } .navbar .nav-right a { color: white; text-decoration: none; margin-left: 20px; font-weight: 600; } .navbar .nav-right a:hover { text-decoration: underline; } .container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); padding: 25px; } h2 { text-align: center; color: #2c3e50; margin-bottom: 20px; } label { display: block; margin-bottom: 6px; font-weight: 600; color: #2c3e50; } input { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ccc; margin-bottom: 15px; font-size: 1rem; } button { background: #4682B4; color: white; padding: 10px 16px; border: none; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: 0.3s; } button:hover { background: #315f86; } .btn-back { display: inline-block; background: #6c757d; color: #fff; text-decoration: none; padding: 8px 15px; border-radius: 8px; font-weight: 600; margin-bottom: 15px; transition: 0.3s; } .btn-back:hover { background: #495057; } </style>
</style>
</head>
<body>

<div class="navbar">
  <div class="nav-left">
    <img src="../images/logo2bg.png" alt="logo">
    <h3>Dashboard User</h3>
  </div>
  <div class="nav-right">
    <a href="dashboard_user.php">Beranda</a>
    <a href="../donasi/donasi.php">Donasi</a>
    <a href="../donasi/transaksi_saya.php">Transaksi</a>
    <a href="profil.php">Profil</a>
    <a href="../auth/logout.php" class="btn-logout">Logout</a>
  </div>
</div>

<div class="container">
  <h2>Profil Saya</h2>
  <a href="dashboard_user.php" class="btn-back">← Kembali</a>

  <form action="profil.php" method="POST">
    <label for="nama">Nama Lengkap</label>
    <input type="text" name="nama_lengkap" id="nama" value="<?= htmlspecialchars($user['nama_lengkap']); ?>" required>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email']); ?>" required>

    <label for="password_baru">Password Baru (Opsional)</label>
    <input type="password" name="password_baru" id="password_baru" placeholder="Isi jika ingin mengganti password">

    <button type="submit">Simpan Perubahan</button>
  </form>
</div>

</body>
</html>
