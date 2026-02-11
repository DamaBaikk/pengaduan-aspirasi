<?php
session_start();
include 'koneksi.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("location:login.php");
    exit();
}

$nama = $_SESSION['nama_lengkap'] ?? "Siswa";
$nis = $_SESSION['username'];


$q_total = mysqli_query($conn, "SELECT id_aspirasi FROM aspirasi WHERE nis='$nis'");
$total_laporan = mysqli_num_rows($q_total);

$q_selesai = mysqli_query($conn, "SELECT id_aspirasi FROM aspirasi WHERE nis='$nis' AND status='Selesai'");
$total_selesai = mysqli_num_rows($q_selesai);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | E-Sarana</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #701290;
            --dark: #4a0e60;
            --glass: rgba(255, 255, 255, 0.95);
            --accent: #f0abfc;
        }

       
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes floatIcon {
            0% { transform: translateY(0px) rotate(-15deg); }
            50% { transform: translateY(-20px) rotate(-10deg); }
            100% { transform: translateY(0px) rotate(-15deg); }
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background: linear-gradient(135deg, var(--dark), var(--primary));
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            color: #1e293b;
            overflow-x: hidden;
        }

       
        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255,255,255,0.2);
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            color: white;
            animation: slideInLeft 0.8s ease-out forwards;
        }

        .logo { 
            font-size: 24px; 
            font-weight: 800; 
            margin-bottom: 50px; 
            text-align: center; 
            letter-spacing: -1px; 
        }

        .nav-menu { flex: 1; }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 15px;
            margin-bottom: 10px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
        }
        .nav-item:hover, .nav-item.active {
            background: white;
            color: var(--primary);
            transform: translateX(8px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .main-content { 
            flex: 1; 
            padding: 40px; 
            overflow-y: auto; 
            animation: fadeInUp 1s ease-out forwards;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            color: white;
        }

        .welcome-card {
            background: var(--glass);
            padding: 40px;
            border-radius: 30px;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .welcome-card:hover { transform: scale(1.01); }

        .welcome-card h2 { font-size: 28px; color: var(--dark); margin-bottom: 10px; }
        .welcome-card p { color: #64748b; }

        .floating-tool {
            position: absolute; 
            right: -20px; 
            bottom: -20px; 
            font-size: 200px; 
            color: rgba(112, 18, 144, 0.05); 
            animation: floatIcon 6s infinite ease-in-out;
            pointer-events: none;
        }

       
        .stats-container { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 30px; 
            margin-bottom: 30  px; 
        }
        
        .stat-card {
            background: rgba(255,255,255,0.15);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            transition: all 0.3s ease;
        }
        .stat-card:hover { 
            transform: translateY(-10px); 
            background: rgba(255,255,255,0.25);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        .stat-card i { font-size: 30px; margin-bottom: 15px; opacity: 0.8; }
        .stat-card h3 { font-size: 32px; font-weight: 800; }

        
        .action-card {
            background: linear-gradient(45deg, #ffffff, #f3e8ff);
            padding: 30px;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.4s ease;
            border: 2px solid transparent;
        }
        .action-card:hover { 
            border-color: var(--accent); 
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .action-btn { 
            background: var(--primary); 
            color: white; 
            padding: 12px 25px; 
            border-radius: 12px; 
            font-weight: 700; 
            transition: 0.3s;
            border: none;
            display: inline-block;
            text-decoration: none;
        }
        .action-btn:hover {
            background: var(--dark);
            box-shadow: 0 8px 15px rgba(112, 18, 144, 0.3);
        }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; padding: 20px; animation: fadeInUp 0.8s ease-out forwards; }
            .main-content { padding: 20px; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo">E-SARANA</div>
        <nav class="nav-menu">
            <a href="index.php" class="nav-item active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="tambah_aspirasi.php" class="nav-item"><i class="fas fa-paper-plane"></i> Buat Laporan</a>
            <a href="riwayat_siswa.php" class="nav-item"><i class="fas fa-history"></i> Riwayat Anda</a>
        </nav>
        <a href="logout.php" class="nav-item" style="color: #e93348;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>

    <main class="main-content">
        <header class="header">
            <div>
                <p style="opacity: 0.8;">Selamat datang kembali,</p>
                <h2 style="font-weight: 800;"><?= $nama ?></h2>
            </div>
            <div style="background: rgba(255,255,255,0.2); padding: 10px 20px; border-radius: 50px; font-weight: 700; font-size: 14px;">
                NIS: <?= $nis ?>
            </div>
        </header>

        <section class="welcome-card">
            <div style="position: relative; z-index: 2;">
                <h2>Laporkan Kerusakan Fasilitas Sekarang!</h2>
                <p>Membantu sekolah menjadi lebih baik dengan laporan yang cepat dan akurat.</p>
                <br>
                <a href="tambah_aspirasi.php" class="action-btn">Buat Laporan Baru</a>
            </div>
            <i class="fas fa-tools floating-tool"></i>
        </section>

        <div class="stats-container">
            <div class="stat-card">
                <i class="fas fa-clipboard-list"></i>
                <p>Total Laporan</p>
                <h3><?= $total_laporan ?></h3>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-double"></i>
                <p>Terselesaikan</p>
                <h3><?= $total_selesai ?></h3>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-alt"></i>
                <p>Hari Ini</p>
                <h3><?= date('d M') ?></h3>
            </div>
        </div>
        <br>
        <a href="riwayat_siswa.php" class="action-card">
            <div>
                <h4 style="color: var(--dark); font-size: 18px;">Lihat Status Laporan Anda</h4>
                <p style="color: #64748b; font-size: 14px;">Pantau perkembangan perbaikan secara real-time.</p>
            </div>
            <div class="action-btn">Riwayat <i class="fas fa-arrow-right"></i></div>
        </a>
    </main>

</body>
</html>