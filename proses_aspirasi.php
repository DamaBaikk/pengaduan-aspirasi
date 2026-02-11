<?php
session_start();
include 'koneksi.php';

if (isset($_POST['kirim'])) {
    $nis      = $_SESSION['nis'];
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $lokasi   = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $laporan  = mysqli_real_escape_string($conn, $_POST['laporan']);
    $tgl      = date("Y-m-d");
    $status   = "Proses";

    $query = "INSERT INTO aspirasi (nis, kategori, lokasi, laporan, tgl_aspirasi, status) 
              VALUES ('$nis', '$kategori', '$lokasi', '$laporan', '$tgl', '$status')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Aspirasi Berhasil Dikirim!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>