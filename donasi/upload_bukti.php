<?php
session_start();
include '../koneksi.php';

// Pastikan user login
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// Cek apakah ada ID transaksi di URL
if (!isset($_GET['id_transaksi'])) {
    echo "<script>alert('ID transaksi tidak ditemukan.'); window.location='../donasi/transaksi_saya.php';</script>";
    exit();
}

$id_transaksi = intval($_GET['id_transaksi']);

// Ambil data transaksi milik user ini
$transaksi_query = mysqli_query($koneksi, "
    SELECT * FROM transaksi_donasi 
    WHERE id_transaksi = $id_transaksi AND id_user = $id_user
");
$transaksi = mysqli_fetch_assoc($transaksi_query);

// Jika tidak ada transaksi, tolak akses
if (!$transaksi) {
    echo "<script>alert('Transaksi tidak ditemukan atau bukan milik Anda.'); window.location='../donasi/transaksi_saya.php';</script>";
    exit();
}

// Proses upload bukti pembayaran
if (isset($_POST['upload'])) {
    if (!empty($_FILES['bukti']['name']) && $_FILES['bukti']['error'] === 0) {
        $targetDir = "../uploads/bukti_donasi/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', basename($_FILES['bukti']['name']));
        $targetFile = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        if (!in_array($fileType, $allowedTypes)) {
            echo "<script>alert('Format file tidak valid. Gunakan JPG, JPEG, PNG, atau PDF.');</script>";
        } elseif ($_FILES['bukti']['size'] > $maxSize) {
            echo "<script>alert('Ukuran file terlalu besar. Maksimal 5MB.');</script>";
        } else {
            if (move_uploaded_file($_FILES['bukti']['tmp_name'], $targetFile)) {
                // Hapus file lama jika ada
                if (!empty($transaksi['bukti_pembayaran']) && file_exists("../" . $transaksi['bukti_pembayaran'])) {
                    @unlink("../" . $transaksi['bukti_pembayaran']);
                }

                // Update database dengan bukti baru
                $path_db = "uploads/bukti_donasi/" . $fileName;
                mysqli_query($koneksi, "
                    UPDATE transaksi_donasi 
                    SET bukti_pembayaran='$path_db', status='Menunggu Konfirmasi', tanggal=NOW() 
                    WHERE id_transaksi=$id_transaksi AND id_user=$id_user
                ");

                echo "<script>alert('Bukti pembayaran berhasil diunggah!'); window.location='../donasi/transaksi_saya.php';</script>";
                exit();
            } else {
                echo "<script>alert('Gagal mengunggah file ke server.');</script>";
            }
        }
    } else {
        echo "<script>alert('Silakan pilih file bukti terlebih dahulu.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Upload Bukti Pembayaran</title>
<style>
  :root{ --primary:#4682B4; --light:#f7faff; }
  body{ font-family:Poppins, sans-serif; background:var(--light); margin:0; padding:0;}
  .container{ max-width:640px; margin:48px auto; background:#fff; padding:22px; border-radius:12px; box-shadow:0 8px 24px rgba(25,40,60,0.06);}
  h2{ margin:0 0 6px; color:#21324a; }
  p.desc{ margin:0 0 14px; color:#4b5a6a; }
  .drop { border:2px dashed rgba(70,130,180,0.35); border-radius:12px; padding:28px; text-align:center; cursor:pointer; transition:.18s; }
  .drop.hover{ background:rgba(70,130,180,0.04); border-color:rgba(70,130,180,0.8); box-shadow:0 6px 20px rgba(70,130,180,0.06); }
  .drop p{ margin:0 0 8px; color:#2c3e50; font-weight:600; }
  .drop small{ color:#6c7a89; display:block; }
  #file-input{ display:none; }
  .preview{ margin-top:16px; display:flex; justify-content:center; align-items:center; gap:12px; flex-wrap:wrap; }
  .preview img{ max-width:160px; max-height:120px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.06); }
  .preview .file-name{ padding:8px 12px; background:#f1f6fb; border-radius:8px; color:#21324a; font-weight:600; }
  .actions{ margin-top:18px; display:flex; gap:12px; justify-content:flex-end; }
  .btn{ background:var(--primary); color:#fff; padding:10px 16px; border-radius:8px; text-decoration:none; border:none; font-weight:600; cursor:pointer; }
  .btn.secondary{ background:#6c757d; }
  .btn:disabled{ opacity:.6; cursor:not-allowed; }
  .note{ margin-top:12px; color:#6c7a89; font-size:13px; }
  @media(max-width:600px){ .actions{ flex-direction:column-reverse; } .btn{ width:100%; } }
</style>
</head>
<body>
<div class="container">
  <h2>Upload Bukti Pembayaran</h2>
  <p class="desc">Unggah bukti transfer untuk donasi <strong>#<?= htmlspecialchars($id_transaksi); ?></strong></p>

  <form id="form" method="post" enctype="multipart/form-data" novalidate>
    <div id="drop" class="drop" tabindex="0">
      <p>Tarik file ke sini atau klik untuk memilih</p>
      <small>Format: JPG, PNG, PDF • Maks: 5MB</small>
    </div>

    <input id="file-input" type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" />
    <div class="preview" id="preview"></div>

    <div class="actions">
      <a class="btn secondary" href="../donasi/transaksi_saya.php">← Kembali</a>
      <button id="uploadBtn" class="btn" name="upload" type="submit" disabled>Upload Bukti</button>
    </div>
    <p class="note">Setelah diunggah, status transaksi berubah menjadi <em>Menunggu Konfirmasi</em>.</p>
  </form>
</div>

<script>
(() => {
  const drop = document.getElementById('drop');
  const fileInput = document.getElementById('file-input');
  const preview = document.getElementById('preview');
  const uploadBtn = document.getElementById('uploadBtn');
  const allowed = ['image/jpeg','image/png','application/pdf'];
  const maxSize = 5 * 1024 * 1024;

  function showFile(file) {
    preview.innerHTML = '';
    if (file.type.startsWith('image/')) {
      const img = document.createElement('img');
      img.src = URL.createObjectURL(file);
      preview.appendChild(img);
    } else {
      const div = document.createElement('div');
      div.className = 'file-name';
      div.textContent = file.name;
      preview.appendChild(div);
    }
    uploadBtn.disabled = false;
  }

  function validateFile(file) {
    if (!allowed.includes(file.type)) return alert('Format tidak valid (JPG, PNG, PDF).');
    if (file.size > maxSize) return alert('Ukuran file terlalu besar (maks 5MB).');
    showFile(file);
  }

  drop.addEventListener('click', () => fileInput.click());
  drop.addEventListener('dragover', e => { e.preventDefault(); drop.classList.add('hover'); });
  drop.addEventListener('dragleave', e => drop.classList.remove('hover'));
  drop.addEventListener('drop', e => {
    e.preventDefault();
    drop.classList.remove('hover');
    const f = e.dataTransfer.files[0];
    if (f) validateFile(f);
  });
  fileInput.addEventListener('change', e => {
    const f = e.target.files[0];
    if (f) validateFile(f);
  });
})();
</script>
</body>
</html>

