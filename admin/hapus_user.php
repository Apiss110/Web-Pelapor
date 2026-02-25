<?php
session_start();
include '../koneksi.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil ID user
if (!isset($_GET['id'])) {
    header("Location: user_manage.php");
    exit();
}

$id_user = intval($_GET['id']);

// Hapus user
mysqli_query($koneksi, "DELETE FROM user WHERE id_user=$id_user");

echo "<script>alert('Pengguna berhasil dihapus!'); window.location='user_manage.php';</script>";
exit();
