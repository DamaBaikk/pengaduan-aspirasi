<?php
require 'config.php';


$id = $_GET['id'];

$data = query("SELECT * FROM input_aspirasi WHERE id_pelaporan = $id")[0];

if (isset($_POST['update'])) {
    $status = $_POST['status'];
    $feedback = $_POST['feedback'];

  
    $query = "UPDATE aspirasi SET 
              status = '$status', 
              feedback = '$feedback' 
              WHERE id_aspirasi = $id";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Status berhasil diperbarui!'); window.location='admin.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Update Aspirasi</title></head>
<body>
    <h2>Umpan Balik & Status Aspirasi</h2>
    <p><strong>Laporan:</strong> <?= $data['ket']; ?></p>
    <p><strong>Lokasi:</strong> <?= $data['lokasi']; ?></p>

    <form action="" method="post">
        <label>Status:</label><br>
        <select name="status">
            <option value="Menunggu">Menunggu</option>
            <option value="Proses">Proses</option>
            <option value="Selesai">Selesai</option>
        </select><br><br>

        <label>Umpan Balik (Feedback):</label><br>
        <textarea name="feedback" required></textarea><br><br>

        <button type="submit" name="update">Simpan Perubahan</button>
    </form>
</body>
</html>