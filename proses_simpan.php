<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nis = $_POST['nis'];
    $id_kategori = $_POST['id_kategori'];
    $lokasi = $_POST['lokasi'];
    $ket = $_POST['ket'];

    $sql = "INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket) 
            VALUES ('$nis', '$id_kategori', '$lokasi', '$ket')";

    if (jalankanQuery($sql)) {
    
        $id_terakhir = mysqli_insert_id($conn);
        $sql_status = "INSERT INTO aspirasi (id_kategori, status) VALUES ('$id_kategori', 'Menunggu')";
        jalankanQuery($sql_status);

        echo "<script>alert('Aspirasi berhasil terkirim!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>