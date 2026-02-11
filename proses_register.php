<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
 
    $nis      = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = $_POST['password'];

    $cek_nis = mysqli_query($conn, "SELECT nis FROM siswa WHERE nis = '$nis'");
    
    if (mysqli_num_rows($cek_nis) > 0) {
        echo "<script>
                alert('Gagal! NIS sudah terdaftar di sistem.');
                window.location='register.php';
              </script>";
    } else {
        
        $password_enkripsi = password_hash($password, PASSWORD_DEFAULT);

       
        $query = "INSERT INTO siswa (nis, nama, password) VALUES ('$nis', '$nama', '$password_enkripsi')";
        $simpan = mysqli_query($conn, $query);

        if ($simpan) {
            echo "<script>
                    alert('Registrasi Berhasil! Silahkan Login.');
                    window.location='login.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Terjadi kesalahan sistem.');
                    window.location='register.php';
                  </script>";
        }
    }
}
?>