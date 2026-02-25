<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id_donasi'])) {
    $id_donasi = intval($_GET['id_donasi']);

    // Hapus semua transaksi terkait dulu
    $hapus_transaksi = mysqli_query($koneksi, "DELETE FROM transaksi_donasi WHERE id_donasi = '$id_donasi'");

    if ($hapus_transaksi) {
        // Lalu hapus donasi utamanya
        $hapus_donasi = mysqli_query($koneksi, "DELETE FROM donasi WHERE id_donasi = '$id_donasi'");

        if ($hapus_donasi) {
            echo "<script>alert('Donasi berhasil dihapus.'); window.location='../admin/dashboard_admin_donasi.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data donasi utama.'); window.location='../admin/dashboard_admin_donasi.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal menghapus transaksi donasi terkait.'); window.location='../admin/dashboard_admin_donasi.php';</script>";
    }
} else {
    echo "<script>alert('ID Donasi tidak valid.'); window.location='../admin/dashboard_admin_donasi.php';</script>";
}
?>

