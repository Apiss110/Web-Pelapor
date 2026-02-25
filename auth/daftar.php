<?php
session_start();
include '../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_telp = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user';

    // Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        echo "<script>alert('Email sudah terdaftar! Silakan gunakan email lain.'); window.location='daftar.php';</script>";
    } else {
        $query = "INSERT INTO user (nama_lengkap, email, no_telp, password, role) 
                  VALUES ('$nama_lengkap', '$email', '$no_telp', '$password', '$role')";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat registrasi!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Daftar Pelapor</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <div class="register-container">
    <div class="register-box">
      <img src="../images/Logo1bg.png" alt="Pelapor Logo" />

      <form method="POST" action="daftar.php">
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" value="<?=htmlspecialchars($nama_lengkap ?? '')?>" required />
        <input type="text" name="no_telp" placeholder="No.Telp" value="<?=htmlspecialchars($no_telp ?? '')?>" required />
        <input type="email" name="email" placeholder="Email" value="<?=htmlspecialchars($email ?? '')?>" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit" class="btn-register">Daftar</button>
      </form>

      <div class="divider">or</div>

      <button class="btn-google-reg" type="button" onclick="alert('Fungsi login Google belum diimplementasikan')">
        <img src="../images/Logo-google.png" alt="Google Logo" />
        Google
      </button>

      <p class="footer-text">
        Sudah punya akun? <a href="login.php">Masuk.</a>
      </p>
    </div>
  </div>
</body>
</html>
