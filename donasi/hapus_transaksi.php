<?php
session_start();
include '../koneksi.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Pastikan ada id_transaksi
if (isset($_POST['id_transaksi'])) {
    $id_transaksi = intval($_POST['id_transaksi']);

    // Cek transaksi ada atau tidak
    $cek = mysqli_query($koneksi, "SELECT * FROM transaksi_donasi WHERE id_transaksi=$id_transaksi");
    if (mysqli_num_rows($cek) > 0) {
        // Hapus transaksi
        mysqli_query($koneksi, "DELETE FROM transaksi_donasi WHERE id_transaksi=$id_transaksi");
        echo "<script>alert('Transaksi berhasil dihapus!'); window.location='../admin/verifikasi_donasi.php';</script>";
        exit();
    } else {
        echo "<script>alert('Transaksi tidak ditemukan!'); window.location='../admin/verifikasi_donasi.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('ID transaksi tidak valid!'); window.location='../admin/verifikasi_donasi.php';</script>";
    exit();
}
?>
