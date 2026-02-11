<?php
session_start();
include 'koneksi.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("location:login.php"); exit();
}

$nis = $_SESSION['username'];
$id = $_GET['id'] ?? '';

$query = mysqli_query($conn, "SELECT * FROM aspirasi WHERE id_aspirasi='$id' AND nis='$nis'");
$data = mysqli_fetch_assoc($query);


if (!$data || $data['status'] != 'Belum Ada Proses') {
    echo "<script>alert('Akses tidak diizinkan atau laporan sedang diproses!'); window.location='riwayat_siswa.php';</script>"; exit();
}

if (isset($_POST['update'])) {
   
    $id_kategori = $_POST['id_kategori']; 
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $laporan = mysqli_real_escape_string($conn, $_POST['laporan']);

    
    $update_query = "UPDATE aspirasi SET id_kategori='$id_kategori', lokasi='$lokasi', laporan='$laporan' WHERE id_aspirasi='$id'";
    
    if(mysqli_query($conn, $update_query)){
        echo "<script>alert('Berhasil diperbarui!'); window.location='riwayat_siswa.php';</script>";
    } else {
        echo "<script>alert('Gagal update: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perbarui Aspirasi | E-Sarana</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <style>
        
        body { background: linear-gradient(135deg, #2d0a3d, #701290); font-family: 'Inter', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; padding: 45px; border-radius: 32px; width: 100%; max-width: 480px; box-shadow: 0 40px 100px rgba(0,0,0,0.4); }
        h2 { font-family: 'Plus Jakarta Sans', sans-serif; color: #701290; text-align: center; font-size: 28px; font-weight: 800; margin-bottom: 30px; letter-spacing: -1px; }
        label { display: block; font-size: 11px; font-weight: 700; color: #94a3b8; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; }
        input, select, textarea { width: 100%; padding: 14px; border: 2px solid #f1f5f9; border-radius: 16px; background: #f8fafc; outline: none; box-sizing: border-box; font-family: inherit; font-weight: 500; transition: 0.3s; }
        input:focus, textarea:focus { border-color: #701290; background: white; box-shadow: 0 0 0 4px #f3e8ff; }
        .btn-update { background: #701290; color: white; border: none; width: 100%; padding: 16px; border-radius: 16px; font-weight: 700; cursor: pointer; margin-top: 15px; font-family: 'Plus Jakarta Sans', sans-serif; transition: 0.3s; }
        .btn-update:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(112, 18, 144, 0.3); }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Aspirasi</h2>
    <form method="POST">
        <div style="margin-bottom: 20px;">
            <label>Kategori</label>
            <select name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php
                $ambil_kategori = mysqli_query($conn, "SELECT * FROM kategori WHERE ket_kategori IN ('Fasilitas Kelas', 'Laboratorium', 'Kamar Mandi')");
                while ($kat = mysqli_fetch_array($ambil_kategori)) {
                    
                    $selected = ($kat['id_kategori'] == $data['id_kategori']) ? 'selected' : '';
                    echo "<option value='$kat[id_kategori]' $selected>$kat[ket_kategori]</option>";
                }
                ?>
            </select>
        </div>
        <div style="margin-bottom: 20px;">
            <label>Lokasi</label>
            <input type="text" name="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>" required>
        </div>
        <div style="margin-bottom: 25px;">
            <label>Deskripsi Laporan</label>
            <textarea name="laporan" rows="4" required><?= htmlspecialchars($data['laporan']) ?></textarea>
        </div>
        <button type="submit" name="update" class="btn-update">Update Aspirasi</button>
        <a href="riwayat_siswa.php" style="display:block; text-align:center; margin-top:20px; color:#94a3b8; text-decoration:none; font-size:13px; font-weight:600;">Kembali ke Riwayat</a>
    </form>
</div>

</body>
</html>