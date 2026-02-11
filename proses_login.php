<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $role = $_POST['role'];
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password']; 

    if ($role == "Administrator") {
      
        $query = mysqli_query($conn, "SELECT * FROM petugas WHERE username='$user' AND password=MD5('$pass')");
        
        if (mysqli_num_rows($query) > 0) {
            $data = mysqli_fetch_assoc($query);
            
            $_SESSION['status'] = "login";
            $_SESSION['role']   = "admin";
            $_SESSION['username'] = $data['username'];
            $_SESSION['nama_lengkap'] = $data['name_petugas']; 
            
            header("location:admin.php");
            exit();
        } else {
            header("location:login.php?pesan=gagal");
            exit();
        }

    } else {
       
        $query = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$user' AND password='$pass'");
        
        if (mysqli_num_rows($query) > 0) {
            $data = mysqli_fetch_assoc($query);
            
            $_SESSION['status']   = "login";
            $_SESSION['role']     = "siswa";
            $_SESSION['username'] = $data['nis']; 
            $_SESSION['nama_lengkap'] = $data['nama']; 
            
            header("location:index.php");
            exit();
        } else {
            
            header("location:login.php?pesan=gagal");
            exit();
        }
    }
}
?>