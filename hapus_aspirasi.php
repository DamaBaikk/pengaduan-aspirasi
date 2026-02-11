<?php
session_start();
include 'koneksi.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("location:login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_aspirasi = $_GET['id'];
    $nis_siswa = $_SESSION['username'];

   
    $query = mysqli_query($conn, "DELETE FROM aspirasi WHERE id_aspirasi = '$id_aspirasi' AND nis = '$nis_siswa'");

    if ($query) {
        echo "<script>alert('Pengaduan berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data.'); window.location='index.php';</script>";
    }
} else {
    header("location:index.php");
}
?>