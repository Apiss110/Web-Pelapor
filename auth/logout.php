<?php
session_start();
session_destroy();

setcookie('remember_token', '', time() - 3600, "/");

// (Opsional) kosongkan token di database juga
include '../koneksi.php';
if (isset($_SESSION['email'])) {
    $stmt = $koneksi->prepare("UPDATE user SET remember_token=NULL WHERE email=?");
    $stmt->bind_param("s", $_SESSION['email']);
    $stmt->execute();
}

header("Location: ../index.php");
exit;
?>
