<?php
require 'config.php';

if (isset($_POST['submit'])) {
    $nis = $_POST['nis'];
    $id_kategori = $_POST['id_kategori'];
    $lokasi = $_POST['lokasi'];
    $ket = $_POST['ket'];


    $query_input = "INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket) 
                    VALUES ('$nis', '$id_kategori', '$lokasi', '$ket')";
    
    if (mysqli_query($conn, $query_input)) {

        $sql_aspirasi = "INSERT INTO aspirasi (status, id_kategori, feedback) 
                         VALUES ('Menunggu', '$id_kategori', 0)";
        mysqli_query($conn, $sql_aspirasi);

        echo "<script>alert('Aspirasi terkirim!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>