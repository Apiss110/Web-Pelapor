<?php
session_start();
include '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data user dari session
    $id_user = intval($_SESSION['id_user']);
    $id_donasi = intval($_POST['id_donasi']);
    $nominal = intval($_POST['nominal']);
    $metode = mysqli_real_escape_string($koneksi, $_POST['metode']);

    // Validasi input
    if ($id_donasi <= 0 || $nominal <= 0 || empty($metode)) {
        echo "<script>alert('Data donasi tidak valid!'); window.history.back();</script>";
        exit;
    }

    // Simpan transaksi baru ke database
    $query = "
        INSERT INTO transaksi_donasi (id_user, id_donasi, nominal, metode, status, tanggal)
        VALUES ('$id_user', '$id_donasi', '$nominal', '$metode', 'Menunggu Konfirmasi', NOW())
    ";

    if (mysqli_query($koneksi, $query)) {
        // Ambil ID transaksi terakhir
        $id_transaksi = mysqli_insert_id($koneksi);

        // Arahkan user ke halaman upload bukti
        echo "<script>
            alert('Donasi berhasil dikirim! Silakan upload bukti pembayaran.');
            window.location = 'upload_bukti.php?id_transaksi=$id_transaksi';
        </script>";
        exit;
    } else {
        echo "<script>alert('Terjadi kesalahan saat menyimpan data transaksi.'); window.history.back();</script>";
        exit;
    }
} else {
    // Jika bukan metode POST, kembalikan ke halaman donasi
    header("Location: ../donasi/donasi.php");
    exit();
}
?>
