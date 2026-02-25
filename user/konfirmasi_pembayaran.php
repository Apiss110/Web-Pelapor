<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$id_donasi = intval($_GET['id_donasi']);
$transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT t.*, d.judul FROM transaksi_donasi t 
     JOIN donasi d ON t.id_donasi=d.id_donasi 
     WHERE t.id_donasi='$id_donasi' AND t.email_user='{$_SESSION['email']}' 
     ORDER BY t.id_transaksi DESC LIMIT 1"
));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $fileName = basename($_FILES["bukti"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;
    move_uploaded_file($_FILES["bukti"]["tmp_name"], $targetFilePath);

    mysqli_query($koneksi, 
        "UPDATE transaksi_donasi 
         SET bukti_pembayaran='$targetFilePath', status='Menunggu Konfirmasi' 
         WHERE id_transaksi='{$transaksi['id_transaksi']}'"
    );

    echo "<script>alert('Bukti pembayaran berhasil dikirim! Tunggu konfirmasi admin.');window.location='transaksi_saya.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Konfirmasi Pembayaran</title>
<link rel="stylesheet" href="../css/konfirmasi_pembayaran.css">
</head>
<body>
<div class="form-card">
  <h2>Konfirmasi Pembayaran</h2>
  <p>Donasi: <b><?= htmlspecialchars($transaksi['judul']) ?></b></p>
  <p>Status Saat Ini: <b><?= htmlspecialchars($transaksi['status']) ?></b></p>

  <form method="POST" enctype="multipart/form-data">
    <label>Upload Bukti Pembayaran (jpg/png):</label>
    <input type="file" name="bukti" accept="image/*" required>
    <button type="submit">Kirim Bukti</button>
  </form>
</div>
</body>
</html>
