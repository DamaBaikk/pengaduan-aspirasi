<?php
session_start();
include 'koneksi.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("location:login.php");
    exit();
}

$nis = $_SESSION['username']; 


if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
  
    $cek = mysqli_query($conn, "SELECT status FROM aspirasi WHERE id_aspirasi='$id' AND nis='$nis'");
    $d = mysqli_fetch_assoc($cek);
    
    if ($d && $d['status'] == 'Belum Ada Proses') {
        mysqli_query($conn, "DELETE FROM aspirasi WHERE id_aspirasi='$id'");
        echo "<script>alert('Laporan berhasil dihapus!'); window.location='riwayat_siswa.php';</script>";
    } else {
        echo "<script>alert('Gagal! Laporan sudah dalam proses atau tidak ditemukan.'); window.location='riwayat_siswa.php';</script>";
    }
}


$keyword = "";
$query_base = "SELECT aspirasi.*, kategori.ket_kategori 
               FROM aspirasi 
               INNER JOIN kategori ON aspirasi.id_kategori = kategori.id_kategori 
               WHERE aspirasi.nis='$nis'";

if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($conn, $_POST['keyword']);
    $query_str = $query_base . " AND (aspirasi.laporan LIKE '%$keyword%' 
                                    OR kategori.ket_kategori LIKE '%$keyword%' 
                                    OR aspirasi.lokasi LIKE '%$keyword%') 
                                    ORDER BY aspirasi.id_aspirasi DESC";
} else {
    $query_str = $query_base . " ORDER BY aspirasi.id_aspirasi DESC";
}

$query = mysqli_query($conn, $query_str);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Aspirasi | E-Sarana</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #701290;
            --dark: #2d0a3d;
            --glass: rgba(255, 255, 255, 0.98);
            --transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes pageReveal {
            from { opacity: 0; transform: translateY(20px); filter: blur(10px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #8b28ae, #2d0a3d);
            background-attachment: fixed;
            min-height: 100vh;
            padding: 40px 20px;
            color: #1e293b;
        }

        .container { max-width: 1100px; margin: 0 auto; animation: pageReveal 1s var(--transition); }

        header h1 { font-size: 32px; font-weight: 800; color: white; margin-bottom: 5px; }

        .glass-card {
            background: var(--glass);
            border-radius: 28px; padding: 35px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .top-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; gap: 15px; flex-wrap: wrap; }
        
        .search-group { display: flex; gap: 10px; flex: 1; max-width: 600px; }

        .search-box {
            display: flex; background: #f8fafc; border: 1.5px solid #e2e8f0;
            padding: 4px 15px; border-radius: 16px; flex: 1; align-items: center;
        }
        .search-box input { border: none; outline: none; padding: 12px; width: 100%; background: transparent; font-weight: 500; }

        .btn { padding: 12px 24px; border-radius: 14px; font-weight: 700; font-size: 13px; cursor: pointer; border: none; display: flex; align-items: center; gap: 8px; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-outline { background: white; border: 1.5px solid #e2e8f0; color: #64748b; }

        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        
        th { text-align: left; padding: 15px 20px; color: #94a3b8; font-size: 11px; font-weight: 700; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; }

        td { padding: 20px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        
        .badge { padding: 6px 14px; border-radius: 10px; font-size: 11px; font-weight: 800; display: inline-block; }
        .status-selesai { background: #dcfce7; color: #15803d; }
        .status-proses { background: #fef3c7; color: #b45309; }
        .status-belum { background: #fee2e2; color: #b91c1c; }

        .btn-action { width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; border-radius: 12px; text-decoration: none; }
        .btn-edit { background: #eff6ff; color: #2563eb; }
        .btn-delete { background: #fff1f2; color: #e11d48; }
        .disabled { opacity: 0.2; pointer-events: none; }
        
        .back-btn { color: white; text-decoration: none; font-weight: 700; margin-top: 30px; display: inline-flex; align-items: center; gap: 10px; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Riwayat Aspirasi</h1>
        <p style="color: rgba(255,255,255,0.7); margin-bottom: 35px;">Pantau status laporan fasilitas sekolah Anda.</p>
    </header>

    <div class="glass-card">
        <form method="POST" class="top-actions">
            <div class="search-group">
                <div class="search-box">
                    <i class="fas fa-search" style="color: #94a3b8;"></i>
                    <input type="text" name="keyword" placeholder="Cari laporan atau lokasi..." value="<?= htmlspecialchars($keyword) ?>">
                </div>
                <button type="submit" name="cari" class="btn btn-primary">CARI</button>
                <?php if($keyword != ""): ?>
                    <a href="riwayat_siswa.php" class="btn btn-outline">RESET</a>
                <?php endif; ?>
            </div>
            <button type="button" onclick="window.print()" class="btn btn-outline"><i class="fas fa-print"></i> PDF</button>
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>TANGGAL</th>
                        <th>LAPORAN</th>
                        <th>STATUS</th>
                        <th style="text-align: center;">OPSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query)): 
                            $status = $row['status'];
                            $locked = ($status != "Belum Ada Proses");
                            $badge_class = ($status == "Selesai") ? "status-selesai" : (($status == "Proses") ? "status-proses" : "status-belum");
                        ?>
                        <tr>
                            <td style="font-weight: 800; color: var(--primary);"><?= date('d M Y', strtotime($row['tgl_aspirasi'])) ?></td>
                            <td>
                                <div style="font-weight: 800; color: #1e293b; font-size: 15px;"><?= $row['ket_kategori'] ?></div>
                                <div style="color: #64748b; font-size: 13px; margin: 4px 0;"><?= $row['laporan'] ?></div>
                                <div style="color: var(--primary); font-size: 11px; font-weight: 700;"><i class="fas fa-map-marker-alt"></i> <?= strtoupper($row['lokasi']) ?></div>
                            </td>
                            <td><span class="badge <?= $badge_class ?>"><?= strtoupper($status) ?></span></td>
                            <td style="text-align: center;">
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <a href="edit_laporan.php?id=<?= $row['id_aspirasi'] ?>" class="btn-action btn-edit <?= $locked ? 'disabled' : '' ?>">
                                        <i class="fas fa-pen-nib"></i>
                                    </a>
                                    <a href="?hapus=<?= $row['id_aspirasi'] ?>" class="btn-action btn-delete <?= $locked ? 'disabled' : '' ?>" onclick="return confirm('Hapus laporan ini?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align: center; padding: 50px; color: #94a3b8;">Tidak ada data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <a href="index.php" class="back-btn"><i class="fas fa-chevron-left"></i> Kembali ke Dashboard</a>
</div>

</body>
</html>