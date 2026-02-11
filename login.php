<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | E-Sarana Pengaduan</title>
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
        }

        .circle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: move 25s infinite linear;
        }

        @keyframes move {
            from { transform: translateY(100vh) scale(0); opacity: 1; }
            to { transform: translateY(-10vh) scale(1.5); opacity: 0; }
        }

        
        .main-container {
            display: flex;
            width: 900px;
            height: 550px;
            background: var(--glass);
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            overflow: hidden;
            backdrop-filter: blur(10px);
            animation: zoomIn 0.8s ease-out;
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

        .side-form { flex: 1.2; padding: 50px; position: relative; background: white; }

        .login-header h2 { font-size: 28px; font-weight: 800; color: #1e293b; margin-bottom: 5px; }

        .alert-gagal {
            background: #fee2e2; color: #b91c1c; padding: 12px 15px;
            border-radius: 12px; margin-bottom: 20px; font-size: 13px;
            font-weight: 700; display: flex; align-items: center; 
            justify-content: space-between; border: 1px solid #fecaca;
            animation: shake 0.5s;
        }

        .form-group { margin-bottom: 15px; position: relative; }
        .form-group label { display: block; font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 5px; }

        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; transition: var(--transition); }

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

        
        .btn-login {
            width: 100%; background: var(--primary); color: white; border: none;
            padding: 15px; border-radius: 12px; font-weight: 800;
            cursor: pointer; transition: var(--transition); margin-top: 10px;
        }

        .btn-login:hover { background: var(--dark); letter-spacing: 2px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

        
        @keyframes zoomIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
        @keyframes slideLeft { from { opacity: 0; transform: translateX(-30px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-5px); } 75% { transform: translateX(5px); } }

        @media (max-width: 850px) { .side-visual { display: none; } .main-container { width: 95%; } }
    </style>
</head>
<body>

    <div class="bg-animate" id="bg"></div>

    <div class="main-container">
        <div class="side-visual">
            <i class="fas fa-paper-plane" style="font-size: 60px; margin-bottom: 20px; animation: bounce 2s infinite;"></i>
            <h1>E-SARANA</h1>
            <p>Laporkan masalah fasilitas sekolah dengan satu klik cepat!</p>
        </div>

        <div class="side-form">
            <div class="login-header">
                <h2>Masuk Portal</h2>
                <p style="color: #64748b; font-size: 14px; margin-bottom: 25px;">Senang melihat Anda kembali!</p>
            </div>

            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"): ?>
                <div class="alert-gagal" id="notif">
                    <span><i class="fas fa-times-circle"></i> Login Gagal!</span>
                    <i class="fas fa-times" onclick="this.parentElement.style.display='none'" style="cursor:pointer"></i>
                </div>
            <?php endif; ?>

            <form action="proses_login.php" method="POST">
                <div class="form-group">
                    <label>Akses</label>    
                    <div class="input-wrapper">
                        <select name="role" class="form-control" onchange="changeLabel(this.value)">
                            <option value="Siswa">Siswa</option>
                            <option value="Administrator">Administrator</option>
                        </select>
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label id="userLabel">NIS</label>
                    <div class="input-wrapper">
                        <input type="text" name="username" class="form-control" placeholder="Masukkan NIS" required>
                        <i class="fas fa-id-card"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>

                <button type="submit" name="login" class="btn-login">LOGIN DASHBOARD</button>
            </form>
            
            <p style="text-align:center; margin-top:20px; font-size:13px;">Belum punya akun? <a href="daftar.php" style="color:var(--primary); font-weight:bold; text-decoration:none;">Daftar</a></p>
        </div>
    </div>

    <script>
        
        const bg = document.getElementById('bg');
        for (let i = 0; i < 15; i++) {
            const circle = document.createElement('div');
            circle.classList.add('circle');
            let size = Math.random() * 100 + 50;
            circle.style.width = size + 'px';
            circle.style.height = size + 'px';
            circle.style.left = Math.random() * 100 + 'vw';
            circle.style.animationDelay = Math.random() * 10 + 's';
            bg.appendChild(circle);
        }

        function changeLabel(val) {
            const label = document.getElementById('userLabel');
            label.style.opacity = '0';
            setTimeout(() => {
                label.innerText = val === 'Administrator' ? 'Username Admin' : 'Username / NIS';
                label.style.opacity = '1';
            }, 200);
        }
    </script>
</body>
</html>