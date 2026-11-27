<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BENGKELACONG - Pusat Perawatan & Servis Kendaraan</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        
        /* KUNCI LAYAR: Mematikan Scrollbar Total */
        html, body { 
            background: #06080e; 
            color: #f1f5f9; 
            width: 100%;
            height: 100vh;
            overflow: hidden !important; 
        }
        
        header { 
            display: flex; justify-content: space-between; align-items: center; 
            padding: 18px 40px; background: rgba(10, 15, 26, 0.85); 
            backdrop-filter: blur(15px); border-bottom: 1px solid rgba(212, 175, 55, 0.25); 
            position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; 
        }
        .logo { font-size: 22px; font-weight: 900; letter-spacing: 2px; color: #fff; }
        .logo span { 
            background: linear-gradient(135deg, #00f2fe 0%, #d4af37 50%, #f3e5ab 100%); 
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; 
        }
        
        nav { display: flex; gap: 30px; align-items: center; }
        nav a { color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 600; transition: 0.3s; letter-spacing: 0.8px; text-transform: uppercase; }
        nav a:hover, nav a.active { 
            background: linear-gradient(135deg, #00f2fe, #d4af37); 
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; 
        }

        .menu-toggle { display: none; flex-direction: column; cursor: pointer; gap: 6px; z-index: 1100; }
        .menu-toggle span { width: 28px; height: 3px; background: linear-gradient(90deg, #00f2fe, #d4af37); border-radius: 3px; transition: 0.3s; }

        /* Hero Area dengan Slideshow Background */
        .hero { 
            text-align: center; 
            width: 100%;
            height: 100vh;
            padding: 120px 20px 40px 20px; 
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 1;
        }

        /* Layer Animasi Slideshow 2 Gambar */
        .hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-size: cover;
            background-position: center 50%;
            background-repeat: no-repeat;
            animation: bgSlideshow 10s infinite ease-in-out;
        }

        @keyframes bgSlideshow {
            0%, 45% {
                background-image: linear-gradient(rgba(6, 8, 14, 0.4), rgba(6, 8, 14, 0.7)), 
                                  url('assets/images/bengkelweb.jpeg');
            }
            50%, 95% {
                background-image: linear-gradient(rgba(6, 8, 14, 0.4), rgba(6, 8, 14, 0.7)), 
                                  url('assets/images/bengkel2.jpeg');
            }
            100% {
                background-image: linear-gradient(rgba(6, 8, 14, 0.4), rgba(6, 8, 14, 0.7)), 
                                  url('assets/images/bengkelweb.jpeg');
            }
        }

        /* JUDUL: Ukuran Dikecilkan ke 32px agar Proporsional dan Rata Gradien */
        .hero h1 { 
            font-size: 32px; 
            font-weight: 900; 
            max-width: 900px;
            margin: 0 auto 15px auto; 
            letter-spacing: 0.8px; 
            line-height: 1.3; 
            background: linear-gradient(135deg, #ffffff 0%, #00f2fe 35%, #d4af37 70%, #f3e5ab 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.7));
        }

        .hero p { 
            color: #cbd5e1; 
            font-size: 15px; 
            max-width: 650px; 
            margin: 0 auto 25px auto; 
            line-height: 1.6; 
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.8);
        }
        
        .btn-booking { 
            background: linear-gradient(135deg, #00f2fe 0%, #4facfe 30%, #d4af37 100%); 
            color: #06080e; padding: 14px 36px; text-decoration: none; font-weight: 900; border-radius: 50px; 
            display: inline-block; box-shadow: 0 10px 30px rgba(0, 242, 254, 0.3); transition: 0.4s; letter-spacing: 1px; text-transform: uppercase; font-size: 13px;
        }
        .btn-booking:hover { transform: translateY(-3px); box-shadow: 0 15px 40px rgba(212, 175, 55, 0.6); background: linear-gradient(135deg, #f3e5ab 0%, #d4af37 50%, #00f2fe 100%); }

        .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; max-width: 1100px; margin: -25px auto 0 auto; padding: 0 20px; position: relative; z-index: 10; }
        .feature-card { 
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.85), rgba(10, 15, 26, 0.92)); 
            border: 1px solid rgba(0, 242, 254, 0.2); padding: 22px 20px; border-radius: 16px; text-align: center; 
            transition: 0.4s; backdrop-filter: blur(12px); box-shadow: 0 15px 30px rgba(0,0,0,0.8); 
        }
        .feature-card:hover { 
            border-color: #d4af37; transform: translateY(-5px); 
            box-shadow: 0 20px 40px rgba(0, 242, 254, 0.2); 
            background: linear-gradient(145deg, rgba(20, 30, 55, 0.95), rgba(12, 18, 30, 0.98));
        }
        .feature-card h3 { 
            background: linear-gradient(135deg, #00f2fe, #d4af37); 
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; 
            margin-bottom: 8px; font-size: 16px; font-weight: 700; 
        }
        .feature-card p { color: #94a3b8; font-size: 13px; line-height: 1.5; }

        footer {
            background: #040508; border-top: 1px solid rgba(212, 175, 55, 0.15);
            padding: 18px 40px; text-align: center; color: #64748b; font-size: 13px;
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;
            position: fixed; bottom: 0; left: 0; width: 100%; z-index: 1000;
        }
        footer a.hidden-admin { color: #334155; text-decoration: none; font-size: 11px; letter-spacing: 1px; transition: 0.3s; }
        footer a.hidden-admin:hover { 
            background: linear-gradient(135deg, #00f2fe, #d4af37); 
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; 
        }

        @media (max-width: 868px) {
            .menu-toggle { display: flex; }
            nav {
                position: fixed; top: 0; left: -280px; width: 260px; height: 100vh;
                background: linear-gradient(180deg, #0f172a, #06080e); flex-direction: column; align-items: flex-start;
                padding: 80px 30px 30px 30px; gap: 20px; border-right: 1px solid rgba(0, 242, 254, 0.25);
                box-shadow: 20px 0 50px rgba(0,0,0,0.9); transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 1050;
            }
            nav.active { left: 0; }
            nav a { width: 100%; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
            .hero h1 { font-size: 26px; }
            footer { flex-direction: column; text-align: center; position: relative; }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">BENGKEL<span>ACONG</span></div>
    <div class="menu-toggle" id="mobile-menu"><span></span><span></span><span></span></div>
    <nav id="nav-menu">
        <a href="index.php" class="active">Beranda</a>
        <a href="layanan.php">Layanan</a>
        <a href="check-status.php">Cek Status</a>
        <a href="booking.php">Booking Servis</a>
    </nav>
</header>

<section class="hero">
    <h1>Solusi Perawatan Kendaraan Kesayangan Anda</h1>
    <p>Memberikan perawatan terbaik untuk kendaraan harian anda motor maupun mobil dengan penanganan mekanik berpengalaman, suku cadang terjamin, dan tempat yang nyaman.</p>
    <a href="booking.php" class="btn-booking">Jadwalkan Servis Sekarang !!</a>
</section>

<div class="features">
    <div class="feature-card">
        <h3>🏆 Mekanik Berpengalaman</h3>
        <p>Penanganan teliti dan profesional untuk menjamin performa kendaraan Anda tetap halus dan optimal.</p>
    </div>
    <div class="feature-card">
        <h3>⚡ Suku Cadang Original</h3>
        <p>Jaminan keaslian komponen dan oli berkualitas tinggi dengan harga yang jujur dan transparan.</p>
    </div>
    <div class="feature-card">
        <h3>🛡️ Pemantauan Real-time</h3>
        <p>Cek status pengerjaan servis kendaraan Anda secara mudah melalui fitur online dari mana saja.</p>
    </div>
</div>

<footer>
    <div>&copy; 2026 BENGKELACONG. All rights reserved. Professional Vehicle Care.</div>
    <div><a href="admin_login.php" class="hidden-admin">🔒 Admin Portal</a></div>
</footer>

<script>
    const mobileMenu = document.getElementById('mobile-menu');
    const navMenu = document.getElementById('nav-menu');
    mobileMenu.addEventListener('click', () => { navMenu.classList.toggle('active'); });
    document.querySelectorAll('nav a').forEach(link => {
        link.addEventListener('click', () => { navMenu.classList.remove('active'); });
    });
</script>
</body>
</html>