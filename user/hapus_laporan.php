<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) && (!isset($_SESSION['role']))) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID laporan tidak ditemukan!'); window.location='laporan_saya.php';</script>";
    exit();
}

$id_laporan = intval($_GET['id']);
$id_user = $_SESSION['id_user'];
$role = $_SESSION['role'];

$query = mysqli_query($koneksi, "SELECT * FROM laporan WHERE id_laporan='$id_laporan'");
$laporan = mysqli_fetch_assoc($query);

if (!$laporan) {
    echo "<script>alert('Laporan tidak ditemukan!'); window.location='laporan_saya.php';</script>";
    exit();
}

if ($role === 'user' && $laporan['id_user'] != $id_user) {
    echo "<script>alert('Anda tidak memiliki akses menghapus laporan ini!'); window.location='laporan_saya.php';</script>";
    exit();
}

if (!empty($laporan['file_laporan']) && file_exists("../" . $laporan['file_laporan'])) {
    @unlink("../" . $laporan['file_laporan']);
}

$hapus = mysqli_query($koneksi, "DELETE FROM laporan WHERE id_laporan='$id_laporan'");

if ($hapus) {
    if ($role === 'admin') {
        echo "<script>alert('Laporan berhasil dihapus!'); window.location='../admin/kelola_laporan.php';</script>";
    } else {
        echo "<script>alert('Laporan berhasil dihapus!'); window.location='laporan_saya.php';</script>";
    }
} else {
    if ($role === 'admin') {
        echo "<script>alert('Gagal menghapus laporan!'); window.location='../admin/kelola_laporan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus laporan!'); window.location='laporan_saya.php';</script>";
    }
}
?>
