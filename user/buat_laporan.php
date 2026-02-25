<?php
session_start();
include '../koneksi.php';

// Pastikan hanya user yang login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}

// Proses kirim laporan
if (isset($_POST['submit'])) {

    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi   = mysqli_real_escape_string($koneksi, $_POST['isi_laporan']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);

    // ambil identitas user
    $id_user = $_SESSION['id_user'];
    $nama_user = mysqli_real_escape_string($koneksi, $_SESSION['nama_lengkap']);

    // Upload file jika ada
    $file_path = null;

    if (!empty($_FILES['file_laporan']['name'])) {

        $allowed = ['jpg','jpeg','png','mp4','mov'];
        $filename = $_FILES['file_laporan']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            echo "<script>alert('Format file tidak diperbolehkan!');</script>";
        } else {

            $new_name = uniqid('laporan_') . '.' . $ext;
            $upload_dir = '../uploads/laporan/';

            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

            $target_file = $upload_dir . $new_name;

            if (move_uploaded_file($_FILES['file_laporan']['tmp_name'], $target_file)) {
                $file_path = 'uploads/laporan/' . $new_name;
            } else {
                echo "<script>alert('Gagal upload file!');</script>";
            }

        }
    }

    // Simpan ke database
    $query = "
        INSERT INTO laporan 
        (id_user, judul, isi_laporan, nama_user, tanggal, status, lokasi, file_laporan) 
        VALUES 
        ('$id_user', '$judul', '$isi', '$nama_user', NOW(), 'Menunggu', '$lokasi', '$file_path')
    ";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Laporan berhasil dikirim!'); window.location='laporan_saya.php';</script>";
        exit();
    } else {
        echo "<script>alert('Terjadi kesalahan saat menyimpan laporan.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buat Laporan | Pelapor</title>
<link rel="stylesheet" href="../css/dashboard.css">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f5f8fb;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 600px;
    margin: 40px auto;
    padding: 25px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}
h2 { text-align: center; margin-bottom: 25px; color: #2c3e50; }

form label { display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50; }

form input, form textarea {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 0.95rem;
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

/* Drag & drop */
#drop-area {
    border: 2px dashed #4682B4;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    margin-bottom: 15px;
    position: relative;
    transition: 0.3s ease;
}
#drop-area.hover { background: #f0f8ff; }
#drop-area p { margin: 0; color: #2c3e50; font-weight: 500; }
#file-input {
    position: absolute;
    width: 100%;
    height: 100%;
    top:0;
    left:0;
    opacity:0;
    cursor: pointer;
}
#preview img, #preview video {
    max-width: 100px;
    margin: 5px;
    border-radius: 8px;
}
</style>
</head>
<body>
<div class="container">
    <h2>Buat Laporan Baru</h2>
    <a href="dashboard_user.php" class="btn-back">← Kembali</a>

    <form method="POST" enctype="multipart/form-data">

        <label>Judul Laporan</label>
        <input type="text" name="judul" required>

        <label>Isi Laporan</label>
        <textarea name="isi_laporan" required></textarea>

        <label>Lokasi Kejadian</label>
        <input type="text" name="lokasi" placeholder="Contoh: Jalan Sudirman, Bandung" required>

        <label>Upload Foto/Video</label>
        <div id="drop-area">
            <p>Tarik file ke sini atau klik untuk memilih</p>
            <input type="file" name="file_laporan" id="file-input" accept=".jpg,.jpeg,.png,.mp4,.mov">
            <div id="preview"></div>
        </div>

        <button type="submit" name="submit" class="submit-btn">Kirim Laporan</button>
    </form>
</div>

<script>
const dropArea = document.getElementById('drop-area');
const fileInput = document.getElementById('file-input');
const preview = document.getElementById('preview');

dropArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropArea.classList.add('hover');
});
dropArea.addEventListener('dragleave', () => {
    dropArea.classList.remove('hover');
});
dropArea.addEventListener('drop', (e) => {
    e.preventDefault();
    dropArea.classList.remove('hover');
    fileInput.files = e.dataTransfer.files;
    showPreview(e.dataTransfer.files);
});
fileInput.addEventListener('change', () => {
    showPreview(fileInput.files);
});

function showPreview(files) {
    preview.innerHTML = '';
    Array.from(files).forEach(file => {
        const ext = file.name.split('.').pop().toLowerCase();
        if(['jpg','jpeg','png'].includes(ext)) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            preview.appendChild(img);
        } else if(['mp4','mov'].includes(ext)) {
            const vid = document.createElement('video');
            vid.src = URL.createObjectURL(file);
            vid.controls = true;
            preview.appendChild(vid);
        }
    });
}
</script>
</body>
</html>
