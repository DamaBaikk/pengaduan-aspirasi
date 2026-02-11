<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != 'admin') {
    header("location:login.php?pesan=belum_login");
    exit();
}

if (isset($_POST['update_data'])) {
    $id    = $_POST['id_aspirasi'];
    $st    = $_POST['status_baru'];
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan_admin']);
    
    $query_update = mysqli_query($conn, "UPDATE aspirasi SET status = '$st', umpan_balik = '$pesan' WHERE id_aspirasi = '$id'");
    if ($query_update) {
        echo "<script>alert('Data Berhasil Diperbarui!'); window.location='admin.php';</script>";
    }
}

if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $query_delete = mysqli_query($conn, "DELETE FROM aspirasi WHERE id_aspirasi = '$id_hapus'");
    if ($query_delete) {
        echo "<script>alert('Data Berhasil Dihapus!'); window.location='admin.php';</script>";
    }
}

$keyword   = $_GET['keyword'] ?? "";
$tgl_cari  = $_GET['cari_tanggal'] ?? "";
$kategori  = $_GET['filter_kategori'] ?? "";

$conditions = [];
if ($keyword != "")  $conditions[] = "(aspirasi.nis LIKE '%$keyword%' OR aspirasi.laporan LIKE '%$keyword%')";
if ($tgl_cari != "") $conditions[] = "aspirasi.tgl_aspirasi = '$tgl_cari'";
if ($kategori != "") $conditions[] = "aspirasi.id_kategori = '$kategori'";

$sql = "SELECT aspirasi.*, kategori.ket_kategori 
        FROM aspirasi 
        INNER JOIN kategori ON aspirasi.id_kategori = kategori.id_kategori";

if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY aspirasi.id_aspirasi DESC";

$total_laporan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi"));
$total_belum   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Belum Ada Proses'"));
$total_proses  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Proses'"));
$total_selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Selesai'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Sarana Admin | Control Panel</title>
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
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body { 
            background: radial-gradient(circle at top right, var(--secondary), var(--bg-body));
            background-attachment: fixed;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .wrapper { max-width: 1450px; margin: auto; }

        .header { 
            color: white; 
            margin-bottom: 30px; 
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 24px;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .header h2 { font-size: 26px; font-weight: 800; letter-spacing: 1px; }

        .stat-container { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-item { padding: 25px; border-radius: 24px; color: white; display: flex; align-items: center; gap: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); transition: var(--transition); }
        .stat-item:hover { transform: translateY(-5px); }
        .stat-icon { width: 55px; height: 55px; background: rgba(255,255,255,0.2); border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .stat-data h3 { font-size: 30px; font-weight: 800; }

        .bg-total { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
        .bg-belum { background: linear-gradient(135deg, #ef4444, #f87171); }
        .bg-proses { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
        .bg-selesai { background: linear-gradient(135deg, #10b981, #34d399); }

        .card-main { background: #ffffff; border-radius: 35px; padding: 40px; box-shadow: 0 40px 80px rgba(0,0,0,0.4); }

    
        .filter-box { background: var(--primary); padding: 25px; border-radius: 20px; margin-bottom: 30px; display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end; }
        .filter-group label { display: block; font-size: 11px; font-weight: 800; color: white; margin-bottom: 8px; text-transform: uppercase; }
        .custom-input { width: 100%; padding: 12px 15px; border-radius: 12px; border: none; font-size: 13px; font-weight: 600; outline: none; }
        .btn-search { background: white; color: var(--primary); border: none; padding: 12px 25px; border-radius: 12px; font-weight: 800; cursor: pointer; transition: 0.3s; }
        .btn-search:hover { background: var(--secondary); color: white; }

       
        .table-container { border-radius: 20px; overflow: hidden; border: 1px solid #f1f5f9; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; padding: 20px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b; }
        td { padding: 20px; border-bottom: 1px solid #f7fafc; font-size: 14px; }
        
        tbody tr:hover { background: #fdf4ff; }

        .status-select { padding: 8px; border-radius: 10px; border: 2px solid #e2e8f0; font-size: 11px; font-weight: 800; outline: none; background: white; }
        .reply-input { padding: 10px 15px; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 13px; flex: 1; outline: none; }
        
        .action-group { display: flex; gap: 10px; align-items: center; }
        .btn-update { background: var(--primary); color: white; border: none; width: 40px; height: 40px; border-radius: 12px; cursor: pointer; transition: 0.3s; }
        .btn-update:hover { background: #000; transform: scale(1.1); }
        
        .btn-delete { color: var(--danger); background: #fff1f2; border: none; width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; text-decoration: none; }
        .btn-delete:hover { background: var(--danger); color: white; }

       
        .footer-nav { margin-top: 35px; display: flex; justify-content: space-between; align-items: center; border-top: 2px solid #f1f5f9; padding-top: 25px; }
        .btn-group-footer { display: flex; gap: 12px; }

        .btn-foot { padding: 12px 22px; border-radius: 14px; text-decoration: none; font-weight: 800; font-size: 12px; display: flex; align-items: center; gap: 8px; transition: var(--transition); }
        
        .btn-history { background: #f1f5f9; color: #64748b; }
        .btn-history:hover { background: var(--primary); color: white; transform: translateY(-2px); }

        .btn-logout-foot { background: #fff1f2; color: var(--danger); }
        .btn-logout-foot:hover { background: var(--danger); color: white; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3); }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="header">
        <h2><i class="fas fa-shield-halved"></i> E-SARANA <span style="font-weight: 400; opacity: 0.7;">CONTROL PANEL</span></h2>
        <p style="font-size: 12px; margin-top: 5px;">Selamat Datang, <b><?= $_SESSION['nama_lengkap'] ?></b></p>
    </div>

    <div class="card-main">
        <div class="stat-container">
            <div class="stat-item bg-total">
                <div class="stat-icon"><i class="fas fa-folder-open"></i></div>
                <div class="stat-data"><p>TOTAL</p><h3><?= $total_laporan ?></h3></div>
            </div>
            <div class="stat-item bg-belum">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-data"><p>PENDING</p><h3><?= $total_belum ?></h3></div>
            </div>
            <div class="stat-item bg-proses">
                <div class="stat-icon"><i class="fas fa-spinner fa-spin"></i></div>
                <div class="stat-data"><p>PROSES</p><h3><?= $total_proses ?></h3></div>
            </div>
            <div class="stat-item bg-selesai">
                <div class="stat-icon"><i class="fas fa-check-double"></i></div>
                <div class="stat-data"><p>SELESAI</p><h3><?= $total_selesai ?></h3></div>
            </div>
        </div>

        <form method="GET" class="filter-box">
            <div class="filter-group" style="flex: 1.5;">
                <label>Cari NIS / Laporan</label>
                <input type="text" name="keyword" class="custom-input" placeholder="Masukkan kata kunci..." value="<?= $keyword ?>">
            </div>
            <div class="filter-group">
                <label>Tanggal</label>
                <input type="date" name="cari_tanggal" class="custom-input" value="<?= $tgl_cari ?>">
            </div>
            <div class="filter-group">
                <label>Kategori</label>
                <select name="filter_kategori" class="custom-input">
                    <option value="">Semua Kategori</option>
                    <?php
                    $kat_res = mysqli_query($conn, "SELECT * FROM kategori");
                    while($k = mysqli_fetch_assoc($kat_res)){
                        $sel = ($kategori == $k['id_kategori']) ? "selected" : "";
                        echo "<option value='".$k['id_kategori']."' $sel>".$k['ket_kategori']."</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn-search"><i class="fas fa-search"></i> CARI</button>
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="50">NO</th>
                        <th width="150">PELAPOR</th>
                        <th>ISI LAPORAN</th>
                        <th width="450">TANGGAPAN & STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $res = mysqli_query($conn, $sql);
                    while ($row = mysqli_fetch_array($res)) {
                        $st = $row['status'];
                        $clr = ($st == 'Selesai') ? 'var(--success)' : (($st == 'Proses') ? 'var(--warning)' : 'var(--danger)');
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <b style="color: var(--primary)"><?= $row['nis'] ?></b><br>
                            <small><?= date('d/m/Y', strtotime($row['tgl_aspirasi'])) ?></small>
                        </td>
                        <td>
                            <p style="font-weight: 600;"><?= $row['laporan'] ?></p>
                            <small style="color: var(--secondary);"><i class="fas fa-location-dot"></i> <?= $row['lokasi'] ?></small>
                        </td>
                        <form method="POST">
                            <input type="hidden" name="id_aspirasi" value="<?= $row['id_aspirasi'] ?>">
                            <td>
                                <div class="action-group">
                                    <select name="status_baru" class="status-select" style="color: <?= $clr ?>; border-color: <?= $clr ?>;">
                                        <option value="Belum Ada Proses" <?= ($st == 'Belum Ada Proses') ? 'selected' : '' ?>>PENDING</option>
                                        <option value="Proses" <?= ($st == 'Proses') ? 'selected' : '' ?>>PROSES</option>
                                        <option value="Selesai" <?= ($st == 'Selesai') ? 'selected' : '' ?>>SELESAI</option>
                                    </select>
                                    <input type="text" name="pesan_admin" class="reply-input" value="<?= $row['umpan_balik'] ?>" placeholder="Tanggapan..." required>
                                    <button type="submit" name="update_data" class="btn-update"><i class="fas fa-save"></i></button>
                                    <a href="admin.php?hapus=<?= $row['id_aspirasi'] ?>" class="btn-delete" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </form>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="footer-nav">
            <p style="color: #94a3b8; font-size: 11px; font-weight: 800;">ADMIN CONTROL &copy; 2026</p>
            <div class="btn-group-footer">
                <a href="history_admin.php" class="btn-foot btn-history"><i class="fas fa-file-lines"></i> HISTORY</a>
                <a href="logout.php" class="btn-foot btn-logout-foot"><i class="fas fa-sign-out-alt"></i> KELUAR</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>