<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("location:login.php");
    exit();
}


$tgl_awal   = $_GET['tgl_awal'] ?? "";
$tgl_akhir  = $_GET['tgl_akhir'] ?? "";
$siswa      = $_GET['filter_siswa'] ?? "";
$status     = $_GET['filter_status'] ?? "";

$conditions = [];
if ($tgl_awal != "" && $tgl_akhir != "") {
    $conditions[] = "aspirasi.tgl_aspirasi BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}
if ($siswa != "")  $conditions[] = "aspirasi.nis = '$siswa'";
if ($status != "") $conditions[] = "aspirasi.status = '$status'";


$sql = "SELECT aspirasi.*, kategori.ket_kategori 
        FROM aspirasi 
        INNER JOIN kategori ON aspirasi.id_kategori = kategori.id_kategori";

if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY aspirasi.tgl_aspirasi DESC";

$query_result = mysqli_query($conn, $sql);
$total_ditemukan = mysqli_num_rows($query_result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>History & Rekapitulasi | E-Sarana Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --primary: #701290; 
            --secondary: #9d2ec0; 
            --bg-body: #4a0e5f;
            --danger: #ef4444;
            --warning: #f59e0b;
            --success: #10b981;
            --transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        
        @keyframes revealContainer {
            0% { opacity: 0; transform: scale(0.98) translateY(30px); filter: blur(10px); }
            100% { opacity: 1; transform: scale(1) translateY(0); filter: blur(0); }
        }
        @keyframes rowSlide {
            0% { opacity: 0; transform: translateX(-20px); }
            100% { opacity: 1; transform: translateX(0); }
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body { 
            background: radial-gradient(circle at top right, var(--secondary), var(--bg-body));
            background-attachment: fixed;
            min-height: 100vh;
            padding: 40px 20px;
            color: #1e293b;
        }

        .wrapper { max-width: 1450px; margin: auto; }
        .header { color: white; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { font-size: 32px; font-weight: 800; }

        .card-main { background: #ffffff; border-radius: 35px; padding: 40px; box-shadow: 0 40px 80px rgba(0,0,0,0.4); animation: revealContainer 1s var(--transition); }

       
        .filter-box { background: var(--primary); padding: 25px; border-radius: 20px; margin-bottom: 30px; display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end; }
        .filter-group { flex: 1; min-width: 180px; }
        .filter-group label { display: block; font-size: 11px; font-weight: 800; color: #ffffff; margin-bottom: 8px; text-transform: uppercase; }
        .custom-input { width: 100%; padding: 12px 15px; border-radius: 12px; border: none; font-size: 13px; font-weight: 600; outline: none; }

        .btn-search { background: #ffffff; color: var(--primary); border: none; padding: 12px 25px; border-radius: 12px; font-weight: 800; cursor: pointer; transition: 0.3s; }
        .btn-search:hover { background: var(--secondary); color: white; }

        .rekap-info { background: #f8fafc; padding: 15px 25px; border-radius: 15px; margin-bottom: 25px; border-left: 5px solid var(--primary); display: flex; justify-content: space-between; align-items: center; }

        
        .table-container { border-radius: 20px; overflow: hidden; border: 1px solid #f1f5f9; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 20px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b; }
        td { padding: 20px; border-bottom: 1px solid #f7fafc; font-size: 14px; }
        
        tbody tr:hover { background: #fdf4ff; }

        .badge { padding: 6px 12px; border-radius: 8px; font-size: 10px; font-weight: 800; }
        .bg-selesai { background: #dcfce7; color: #166534; }
        .bg-proses { background: #fef9c3; color: #854d0e; }
        .bg-belum { background: #fee2e2; color: #991b1b; }

        .footer-actions { margin-top: 35px; display: flex; gap: 15px; }
        .btn-action { padding: 14px 28px; border-radius: 14px; text-decoration: none; font-weight: 800; display: flex; align-items: center; gap: 10px; transition: 0.3s; }
        .btn-back { background: #f1f5f9; color: #64748b; }
        .btn-print { background: var(--primary); color: white; }

        
        @media print {
          
            .no-print, 
            .filter-box, 
            .footer-actions, 
            .header p,
            #reset-link { 
                display: none !important; 
            }

            body { background: white !important; padding: 0 !important; }
            .wrapper { max-width: 100% !important; margin: 0 !important; }
            .card-main { box-shadow: none !important; border: none !important; padding: 0 !important; }
            
            
            .header { color: black !important; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
            .header h2 { font-size: 24px !important; }

         
            table { width: 100% !important; border: 1px solid #ddd !important; }
            th { background: #f0f0f0 !important; color: black !important; border: 1px solid #ddd !important; }
            td { border: 1px solid #ddd !important; color: black !important; }
            
            .badge { border: 1px solid #ccc !important; color: black !important; background: transparent !important; }
            
            tbody tr { animation: none !important; transform: none !important; }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="header">
        <h2><i class="fas fa-history"></i> HISTORY LAPORAN</h2>
        <p style="font-weight: 600; opacity: 0.8;">Admin Control Center</p>
    </div>

    <div class="card-main">
        <form method="GET" class="filter-box no-print">
            <div class="filter-group">
                <label>Mulai Tanggal</label>
                <input type="date" name="tgl_awal" class="custom-input" value="<?= $tgl_awal ?>">
            </div>
            <div class="filter-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="tgl_akhir" class="custom-input" value="<?= $tgl_akhir ?>">
            </div>
            <div class="filter-group">
                <label>Siswa (NIS)</label>
                <select name="filter_siswa" class="custom-input">
                    <option value="">Semua Siswa</option>
                    <?php 
                    $gs = mysqli_query($conn, "SELECT DISTINCT nis FROM aspirasi");
                    while($s = mysqli_fetch_array($gs)) { 
                        echo "<option value='".$s['nis']."' ".($siswa == $s['nis'] ? "selected" : "").">".$s['nis']."</option>"; 
                    } 
                    ?>
                </select>
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select name="filter_status" class="custom-input">
                    <option value="">Semua Status</option>
                    <option value="Belum Ada Proses" <?= ($status == 'Belum Ada Proses') ? 'selected' : '' ?>>Belum Ada Proses</option>
                    <option value="Proses" <?= ($status == 'Proses') ? 'selected' : '' ?>>Proses</option>
                    <option value="Selesai" <?= ($status == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
            <button type="submit" class="btn-search"><i class="fas fa-filter"></i> FILTER</button>
            <a href="history_admin.php" id="reset-link" style="color: white; text-decoration: none; font-size: 11px; font-weight: 800; margin-left: 10px; border-bottom: 1px solid white;">RESET</a>
        </form>

        <div class="rekap-info">
            <div><i class="fas fa-chart-pie" style="color: var(--primary); margin-right: 10px;"></i> Ringkasan Data Rekapitulasi</div>
            <div>Ditemukan: <span><?= $total_ditemukan ?> Laporan</span></div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>TANGGAL</th>
                        <th>PELAPOR</th>
                        <th>KATEGORI & LOKASI</th>
                        <th>DETAIL LAPORAN</th>
                        <th>STATUS</th>
                        <th>TANGGAPAN ADMIN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($total_ditemukan > 0): ?>
                        <?php while ($row = mysqli_fetch_array($query_result)): 
                            $st = $row['status'];
                            $badge_class = ($st == 'Selesai') ? 'bg-selesai' : (($st == 'Proses') ? 'bg-proses' : 'bg-belum');
                        ?>
                        <tr>
                            <td style="white-space: nowrap; font-weight: 700;"><?= date('d/m/Y', strtotime($row['tgl_aspirasi'])) ?></td>
                            <td><strong><?= $row['nis'] ?></strong></td>
                            <td>
                                <div style="font-weight: 800;"><?= $row['ket_kategori'] ?></div>
                                <div style="font-size: 11px; color: #64748b;"><i class="fas fa-map-pin"></i> <?= $row['lokasi'] ?></div>
                            </td>
                            <td style="max-width: 250px; line-height: 1.5;"><?= $row['laporan'] ?></td>
                            <td><span class="badge <?= $badge_class ?>"><?= $st ?></span></td>
                            <td style="font-style: italic; color: #64748b; font-size: 13px;">
                                <?= !empty($row['umpan_balik']) ? '"' . $row['umpan_balik'] . '"' : '<span style="color:#cbd5e1">Menunggu tanggapan...</span>' ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 80px;">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="footer-actions no-print">
            <a href="admin.php" class="btn-action btn-back"><i class="fas fa-chevron-left"></i> KEMBALI</a>
            <button onclick="window.print()" class="btn-action btn-print" style="cursor: pointer; border: none;">
                <i class="fas fa-file-pdf"></i> EKSPOR KE PDF
            </button>
        </div>
    </div>
</div>

</body>
</html>