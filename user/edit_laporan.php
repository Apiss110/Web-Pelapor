<?php
session_start();
include '../koneksi.php';

// Pastikan hanya user
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);
$id_user = $_SESSION['id_user'];

// Ambil laporan berdasarkan id_user (bukan nama_user)
$query = mysqli_query($koneksi, "
    SELECT * FROM laporan 
    WHERE id_laporan = $id AND id_user = '$id_user'
");

$laporan = mysqli_fetch_assoc($query);

if (!$laporan) {
    echo "<script>alert('Laporan tidak ditemukan atau tidak bisa diedit!'); window.location='laporan_saya.php';</script>";
    exit();
}

// Proses submit update
if (isset($_POST['submit'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi_laporan']);

    mysqli_query($koneksi, "
        UPDATE laporan 
        SET judul='$judul', isi_laporan='$isi' 
        WHERE id_laporan=$id AND id_user='$id_user'
    ");

    echo "<script>alert('Laporan berhasil diperbarui!'); window.location='laporan_saya.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Laporan | Pelapor</title>
<link rel="stylesheet" href="../css/dashboard.css">
<style>
.container {
    max-width: 600px;
    margin: 40px auto;
    padding: 25px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

h2 { text-align: center; margin-bottom: 25px; color: #2c3e50; }

form label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #2c3e50;
}

form input, form textarea {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 0.95rem;
    resize: vertical;
}

form textarea { min-height: 120px; }

button.submit-btn {
    width: 100%;
    padding: 12px;
    background: #4682B4;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}

button.submit-btn:hover { background: #315f86; transform: scale(1.03); }

.btn-back {
    display: inline-block;
    margin-bottom: 20px;
    background: #6c757d;
    color: #fff;
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 8px;
    transition: 0.3s ease;
}

.btn-back:hover { background: #495057; transform: scale(1.03); }
</style>
</head>
<body>
<div class="container">
    <h2>Edit Laporan</h2>
    <a href="lihat_laporan.php" class="btn-back">← Kembali</a>

    <form method="POST">
        <label>Judul Laporan</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($laporan['judul']) ?>" required>

        <label>Isi Laporan</label>
        <textarea name="isi_laporan" required><?= htmlspecialchars($laporan['isi_laporan']) ?></textarea>

        <button type="submit" name="submit" class="submit-btn">Perbarui Laporan</button>
    </form>
</div>
</body>
</html>
