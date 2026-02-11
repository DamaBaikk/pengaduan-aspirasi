<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Sarana | Pengaduan Fasilitas Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #81059f;
            --dark: #4c035e;
            --accent: #c026d3;
            --glass: rgba(255, 255, 255, 0.12);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            height: 100vh;
            background: radial-gradient(circle at top right, #81059f, #2e023a);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: white;
        }

  
        .orb {
            position: absolute;
            width: 600px;
            height: 600px;
            background: var(--accent);
            filter: blur(120px);
            border-radius: 50%;
            z-index: 1;
            opacity: 0.4;
            animation: moveOrb 20s infinite alternate;
        }

        @keyframes moveOrb {
            from { transform: translate(-10%, -10%); }
            to { transform: translate(20%, 20%); }
        }

      
        .hero-card {
            position: relative;
            z-index: 10;
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 80px 50px;
            border-radius: 50px;
            text-align: center;
            max-width: 800px;
            width: 90%;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            animation: slideUp 1s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .badge {
            display: inline-block;
            background: rgba(255,255,255,0.1);
            padding: 8px 20px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            border: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 25px;
            color: #f5d0fe;
        }

        h1 {
            font-size: clamp(40px, 7vw, 75px);
            font-weight: 800;
            line-height: 1;
            margin-bottom: 20px;
            letter-spacing: -3px;
        }

        h1 span {
            display: block;
            background: linear-gradient(to right, #fff, #f5d0fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            opacity: 0.8;
        }

        p {
            font-size: 18px;
            color: #d8b4fe;
            max-width: 550px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

    
        .btn-start {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: white;
            color: var(--dark);
            text-decoration: none;
            padding: 22px 50px;
            border-radius: 20px;
            font-weight: 800;
            font-size: 18px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            text-transform: uppercase;
        }

        .btn-start:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px rgba(129, 5, 159, 0.4);
            background: #fdf2ff;
        }

        .btn-start i {
            transition: 0.3s;
        }

        .btn-start:hover i {
            transform: translateX(8px);
        }

        
        .particle {
            position: absolute;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            pointer-events: none;
            animation: float 15s infinite linear;
        }

        @keyframes float {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            50% { opacity: 0.5; }
            100% { transform: translateY(-10vh) scale(1.2); opacity: 0; }
        }
    </style>
</head>
<body>

    <div class="orb"></div>
    <div id="particles"></div>

    <div class="hero-card">
        <div class="badge">Sistem Pengaduan Digital</div>
        <h1>Portal Aspirasi <span>Sarana Sekolah.</span></h1>
        <p>Temukan kerusakan? Jangan diam saja. Laporkan sekarang untuk sekolah yang lebih nyaman dan berkualitas.</p>
        
        <div class="cta">
            <a href="login.php" class="btn-start">
                Mulai Laporan <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>

    <script>
    
        const container = document.getElementById('particles');
        for (let i = 0; i < 20; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            const size = Math.random() * 40 + 5 + "px";
            particle.style.width = size;
            particle.style.height = size;
            particle.style.left = Math.random() * 100 + "vw";
            particle.style.animationDuration = Math.random() * 10 + 10 + "s";
            particle.style.animationDelay = Math.random() * 5 + "s";
            container.appendChild(particle);
        }
    </script>
</body>
</html>