<?php
include 'koneksi.php';

if (isset($_POST['daftar'])) {
   
    $nis      = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas    = mysqli_real_escape_string($conn, $_POST['kelas']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    
    $cek_nis = mysqli_query($conn, "SELECT * FROM siswa WHERE nis = '$nis'");
    
    if (mysqli_num_rows($cek_nis) > 0) {
        echo "<script>alert('Gagal! NIS sudah terdaftar.'); window.location='daftar.php';</script>";
    } else {
       
        $sql = "INSERT INTO siswa (nis, nama, kelas, password) 
                VALUES ('$nis', '$nama', '$kelas', '$password')";
        
        $simpan = mysqli_query($conn, $sql);

        if ($simpan) {
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Gagal daftar: " . mysqli_error($conn) . "'); window.location='daftar.php';</script>";
        }
    }
}
?>