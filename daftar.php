<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | E-Sarana Pengaduan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #81059f;
            --dark: #5a046f;
            --glass: rgba(255, 255, 255, 0.95);
            --transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background: #f0f2f5;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .bg-animate {
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, var(--dark), var(--primary));
            z-index: -1;
         
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .circle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: move 25s infinite linear;
            filter: blur(2px); 

        @keyframes move {
            from { transform: translateY(100vh) scale(0); opacity: 1; }
            to { transform: translateY(-10vh) scale(1.5); opacity: 0; }
        }

        
        .main-container {
            display: flex;
            width: 950px; 
            height: 600px; 
            background: var(--glass);
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            overflow: hidden;
            backdrop-filter: blur(10px);
            animation: zoomIn 0.8s ease-out;
            position: relative;
        }

        .side-visual {
            flex: 1;
            background: linear-gradient(135deg, var(--dark), var(--primary));
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
            color: white;
            text-align: center;
        }

        .side-visual h1 { 
            font-size: 50px; font-weight: 900; letter-spacing: -2px; 
            animation: slideLeft 0.8s ease-out;
        }

        .side-visual p {
            font-size: 16px;
            line-height: 1.6;
            opacity: 0.9;
            margin-top: 15px;
            animation: slideLeft 1s ease-out 0.2s;
        }

        .side-form { flex: 1.5; padding: 40px; background: white; overflow-y: auto; } 

        .register-header h2 { font-size: 28px; font-weight: 800; color: #1e293b; margin-bottom: 5px; animation: fadeInUp 0.6s forwards 0.3s; opacity: 0; }
        .register-header p { color: #64748b; font-size: 14px; margin-bottom: 25px; animation: fadeInUp 0.6s forwards 0.4s; opacity: 0; }

      
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group { margin-bottom: 15px; position: relative; opacity: 0; animation: fadeInUp 0.6s forwards; }
   
        .form-group:nth-child(1) { animation-delay: 0.5s; }
        .form-group:nth-child(2) { animation-delay: 0.6s; }
        .form-group:nth-child(3) { animation-delay: 0.7s; grid-column: span 2; } 
        .form-group:nth-child(4) { animation-delay: 0.8s; grid-column: span 2; } 

        .form-group label { display: block; font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 5px; }

        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: #94a3b8; transition: var(--transition);
        }

        .form-control {
            width: 100%; padding: 12px 15px 12px 45px;
            border: 2px solid #f1f5f9; border-radius: 12px;
            font-size: 14px; font-weight: 600; transition: var(--transition);
        }

        .form-control:focus {
            outline: none; border-color: var(--primary);
            box-shadow: 0 0 15px rgba(129, 5, 159, 0.2);
            transform: scale(1.02); 
        }

        .form-control:focus + i { color: var(--primary); transform: translateY(-50%) scale(1.2); }

  
        .btn-register {
            width: 100%; background: var(--primary); color: white; border: none;
            padding: 15px; border-radius: 12px; font-weight: 800;
            cursor: pointer; transition: var(--transition); margin-top: 20px;
            animation: fadeInUp 0.6s forwards 1s; opacity: 0;
        }

        .btn-register:hover { background: var(--dark); letter-spacing: 1.5px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

     
        .back-to-login {
            text-align: center; margin-top: 20px; font-size: 13px; color: #64748b;
            animation: fadeInUp 0.6s forwards 1.1s; opacity: 0;
        }
        .back-to-login a { color: var(--primary); font-weight: bold; text-decoration: none; }

      
        @keyframes zoomIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
        @keyframes slideLeft { from { opacity: 0; transform: translateX(-30px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        
        @media (max-width: 992px) {
            .main-container { width: 90%; height: auto; min-height: 500px; }
            .side-visual { display: none; }
            .side-form { flex: 1; padding: 30px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group:nth-child(3), .form-group:nth-child(4) { grid-column: span 1; }
        }
    </style>
</head>
<body>

    <div class="bg-animate" id="bg"></div>

    <div class="main-container">
        <div class="side-visual">
            <i class="fas fa-user-plus" style="font-size: 60px; margin-bottom: 20px; animation: bounce 2s infinite;"></i>
            <h1>Gabung Sekarang!</h1>
            <p>Daftarkan diri Anda untuk akses penuh ke sistem pengaduan sarana sekolah.</p>
        </div>

        <div class="side-form">
            <div class="register-header">
                <h2>Buat Akun Siswa</h2>
                <p>Silakan isi data diri Anda di bawah ini dengan lengkap.</p>
            </div>

            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "sukses"): ?>
                <div class="alert-gagal" style="background:#d1fae5; color:#065f46; border:1px solid #a7f3d0; animation:none;" id="regisSuccess">
                    <span><i class="fas fa-check-circle"></i> Registrasi berhasil! Silakan login.</span>
                    <i class="fas fa-times" onclick="this.parentElement.style.display='none'" style="cursor:pointer"></i>
                </div>
            <?php elseif(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"): ?>
                <div class="alert-gagal" id="regisFailed">
                    <span><i class="fas fa-exclamation-circle"></i> Registrasi gagal. NIS mungkin sudah terdaftar.</span>
                    <i class="fas fa-times" onclick="this.parentElement.style.display='none'" style="cursor:pointer"></i>
                </div>
            <?php endif; ?>

            <form action="proses_register.php" method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nomor Induk Siswa (NIS)</label>
                        <div class="input-wrapper">
                            <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS Anda" required>
                            <i class="fas fa-id-card"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Kelas</label>
                        <div class="input-wrapper">
                            <input type="text" name="kelas" class="form-control" placeholder="Contoh: XI RPL 1" required>
                            <i class="fas fa-chalkboard"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <div class="input-wrapper">
                            <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap Anda" required>
                            <i class="fas fa-user"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Kata Sandi</label>
                        <div class="input-wrapper">
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                            <i class="fas fa-lock"></i>
                        </div>
                    </div>
                </div>

                <button type="submit" name="register" class="btn-register">DAFTAR SEKARANG</button>
            </form>
            
            <p class="back-to-login">Sudah punya akun? <a href="login.php">Login Kembali</a></p>
        </div>
    </div>

    <script>
        
        const bg = document.getElementById('bg');
        for (let i = 0; i < 20; i++) { 
            const circle = document.createElement('div');
            circle.classList.add('circle');
            let size = Math.random() * 120 + 60; 
            circle.style.width = size + 'px';
            circle.style.height = size + 'px';
            circle.style.left = Math.random() * 100 + 'vw';
            circle.style.animationDelay = Math.random() * 15 + 's'; 
            circle.style.animationDuration = Math.random() * 25 + 15 + 's'; 
            bg.appendChild(circle);
        }
    </script>
</body>
</html>