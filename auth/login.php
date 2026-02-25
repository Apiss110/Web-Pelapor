<?php
session_start();
include '../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(trim(mysqli_real_escape_string($koneksi, $_POST['email'])));
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: ../admin/dashboard_admin.php");
        } else {
            header("Location: ../index.php");
        }
        exit;
    } else {
        echo "<script>alert('Email atau password salah!'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Pelapor</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="login-container">
  <div class="login-box">
    <div class="logo">
      <img src="../images/Logo1bg.png" alt="Pelapor Logo" />
    </div>
    <form method="POST" action="login.php">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn-login">Masuk</button>
    </form>
    <p class="signup-text">Belum punya akun? <a href="daftar.php">Daftar</a></p>
  </div>
</div>
</body>
</html>
