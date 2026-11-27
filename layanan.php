<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM layanan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Layanan Eksklusif - BENGKELACONG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #06080e; color: #f1f5f9; display: flex; flex-direction: column; min-height: 100vh; }
        
        header { display: flex; justify-content: space-between; align-items: center; padding: 20px 40px; background: rgba(10, 15, 26, 0.85); backdrop-filter: blur(15px); border-bottom: 1px solid rgba(212, 175, 55, 0.25); position: sticky; top: 0; z-index: 1000; }
        .logo { font-size: 22px; font-weight: 900; letter-spacing: 2px; color: #fff; }
        .logo span { background: linear-gradient(135deg, #00f2fe 0%, #d4af37 50%, #f3e5ab 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        
        nav { display: flex; gap: 30px; align-items: center; }
        nav a { color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 600; transition: 0.3s; text-transform: uppercase; letter-spacing: 0.8px; }
        nav a:hover, nav a.active { background: linear-gradient(135deg, #00f2fe, #d4af37); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        .menu-toggle { display: none; flex-direction: column; cursor: pointer; gap: 6px; z-index: 1100; }
        .menu-toggle span { width: 28px; height: 3px; background: linear-gradient(90deg, #00f2fe, #d4af37); border-radius: 3px; transition: 0.3s; }

        .container { max-width: 1200px; margin: 70px auto; padding: 0 30px; flex: 1; width: 100%; }
        h2 { background: linear-gradient(135deg, #00f2fe, #d4af37, #f3e5ab); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-align: center; margin-bottom: 50px; font-size: 36px; font-weight: 800; letter-spacing: 1px; }
        
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 35px; }
        .card { background: linear-gradient(145deg, rgba(15, 23, 42, 0.9), rgba(10, 15, 26, 0.95)); border: 1px solid rgba(0, 242, 254, 0.2); padding: 40px 35px; border-radius: 20px; transition: 0.4s; backdrop-filter: blur(12px); box-shadow: 0 20px 40px rgba(0,0,0,0.8); }
        .card:hover { border-color: #d4af37; transform: translateY(-8px); box-shadow: 0 25px 50px rgba(0, 242, 254, 0.25); background: linear-gradient(145deg, rgba(20, 30, 55, 0.95), rgba(12, 18, 30, 0.98)); }
        .card h3 { color: #fff; margin-bottom: 15px; font-size: 22px; font-weight: 700; }
        .card p { color: #94a3b8; font-size: 15px; line-height: 1.7; margin-bottom: 25px; }
        .price { font-size: 24px; font-weight: 900; background: linear-gradient(135deg, #00f2fe, #d4af37); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 20px; }
        .time { color: #64748b; font-size: 14px; display: flex; align-items: center; gap: 8px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 15px; }

        footer { background: #040508; border-top: 1px solid rgba(212, 175, 55, 0.15); padding: 30px 40px; text-align: center; color: #64748b; font-size: 13px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        footer a.hidden-admin { color: #334155; text-decoration: none; font-size: 11px; letter-spacing: 1px; transition: 0.3s; }
        footer a.hidden-admin:hover { background: linear-gradient(135deg, #00f2fe, #d4af37); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        @media (max-width: 868px) {
            .menu-toggle { display: flex; }
            nav { position: fixed; top: 0; left: -280px; width: 260px; height: 100vh; background: linear-gradient(180deg, #0f172a, #06080e); flex-direction: column; align-items: flex-start; padding: 80px 30px 30px 30px; gap: 20px; border-right: 1px solid rgba(0, 242, 254, 0.25); box-shadow: 20px 0 50px rgba(0,0,0,0.9); transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1); z-index: 1050; }
            nav.active { left: 0; }
            nav a { width: 100%; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
            footer { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>
<header>
    <div class="logo">BENGKEL<span>ACONG</span></div>
    <div class="menu-toggle" id="mobile-menu"><span></span><span></span><span></span></div>
    <nav id="nav-menu">
        <a href="index.php">Beranda</a>
        <a href="layanan.php" class="active">Layanan</a>
        <a href="check-status.php">Cek Status</a>
        <a href="booking.php">Booking Servis</a>
    </nav>
</header>

<div class="container">
    <h2>Katalog Layanan Eksklusif</h2>
    <div class="grid">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($row['nama_layanan']); ?></h3>
            <p><?php echo htmlspecialchars($row['deskripsi']); ?></p>
            <div class="price">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></div>
            <div class="time">⏱️ Estimasi Pengerjaan: <b style="color: #fff;"><?php echo htmlspecialchars($row['estimasi_waktu']); ?></b></div>
        </div>
        <?php endwhile; ?>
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