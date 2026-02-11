<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("location:login.php");
    exit();
}

$nis = $_SESSION['username'];

if (isset($_POST['kirim'])) {
    $id_kategori = $_POST['id_kategori']; 
    $lokasi      = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $laporan     = mysqli_real_escape_string($conn, $_POST['laporan']);
    $tgl         = date('Y-m-d'); 
    $status      = "Belum Ada Proses"; 

    $query = mysqli_query($conn, "INSERT INTO aspirasi (nis, id_kategori, lokasi, laporan, tgl_aspirasi, status) 
                                  VALUES ('$nis', '$id_kategori', '$lokasi', '$laporan', '$tgl', '$status')");

    if ($query) {
        echo "<script>alert('Laporan berhasil terkirim!'); window.location='riwayat_siswa.php';</script>";
    } else {
        echo "<script>alert('Gagal mengirim laporan: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Laporan | E-Sarana</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        
        :root { --primary: #701290; --dark: #3b0a4d; --glass: rgba(255, 255, 255, 0.95); }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: linear-gradient(135deg, var(--dark), var(--primary)); background-attachment: fixed; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .form-container { background: var(--glass); width: 100%; max-width: 600px; padding: 40px; border-radius: 35px; box-shadow: 0 25px 50px rgba(0,0,0,0.3); }
        .header-form { text-align: center; margin-bottom: 30px; }
        .header-form i { font-size: 50px; color: var(--primary); margin-bottom: 15px; }
        .header-form h2 { color: var(--dark); font-weight: 800; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 700; color: #475569; font-size: 14px; }
        .form-control { width: 100%; padding: 15px 20px; border-radius: 15px; border: 2px solid #f1f5f9; background: #f8fafc; outline: none; transition: 0.3s; font-size: 15px; }
        .form-control:focus { border-color: var(--primary); background: white; box-shadow: 0 0 0 4px rgba(112, 18, 144, 0.1); }
        .btn-submit { width: 100%; background: var(--primary); color: white; padding: 16px; border: none; border-radius: 15px; font-size: 16px; font-weight: 800; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-submit:hover { background: var(--dark); transform: translateY(-3px); }
        .btn-back { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #64748b; font-weight: 600; font-size: 14px; }
    </style>
</head>
<body>

<div class="form-container">
    <div class="header-form">
        <i class="fas fa-paper-plane"></i>
        <h2>Buat Laporan Baru</h2>
        <p>Laporkan fasilitas yang rusak untuk segera diperbaiki.</p>
    </div>

    <form action="" method="POST">
        <div class="form-group">
            <label>Kategori Fasilitas</label>
            <select name="id_kategori" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php
                
                $ambil_kategori = mysqli_query($conn, "SELECT * FROM kategori WHERE ket_kategori IN ('Fasilitas Kelas', 'Laboratorium', 'Kamar Mandi')");
                while ($data = mysqli_fetch_array($ambil_kategori)) {
                    echo "<option value='$data[id_kategori]'>$data[ket_kategori]</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Lokasi Spesifik</label>
            <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Kelas XII RPL 1" required>
        </div>

        <div class="form-group">
            <label>Detail Laporan Kerusakan</label>
            <textarea name="laporan" class="form-control" rows="5" placeholder="Jelaskan secara detail apa yang rusak..." required></textarea>
        </div>

        <button type="submit" name="kirim" class="btn-submit">
            KIRIM LAPORAN SEKARANG
        </button>

        <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
    </form>
</div>

</body>
</html>