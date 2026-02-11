<?php
session_start();
include 'koneksi.php';

$nis      = $_POST['nis'];
$password = $_POST['password'];

$login = mysqli_query($conn, "SELECT * FROM user WHERE nis='$nis' AND password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0){
    $data = mysqli_fetch_assoc($login);

    
    $_SESSION['nis']  = $data['nis'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role']; 

   
    if($data['role'] == "admin"){
        header("location:admin.php");
    } else {
        header("location:index.php");
    }
} else {
    header("location:login.php?pesan=gagal");
}
?>