<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'koneksi.php';

$hasil_pencarian = null;
$pencarian_dilakukan = false;

if (isset($_POST['lacak']) || isset($_GET['plat'])) {
    $pencarian_dilakukan = true;
    $plat_nomor = mysqli_real_escape_string($conn, $_POST['plat_nomor'] ?? $_GET['plat']);

    // Query langsung mencari ke tabel transaksi dan digabung (JOIN) ke tabel layanan
    $query = "SELECT t.*, l.nama_layanan, l.harga 
              FROM transaksi t 
              LEFT JOIN layanan l ON t.id_layanan = l.id_layanan 
              WHERE t.plat_nomor LIKE '%$plat_nomor%' 
              ORDER BY t.created_at DESC LIMIT 1";
              
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $hasil_pencarian = mysqli_fetch_assoc($result);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Status Servis - BENGKELACONG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #06080e; color: #f1f5f9; display: flex; flex-direction: column; min-height: 100vh; }
        
        header { display: flex; justify-content: space-between; align-items: center; padding: 20px 40px; background: rgba(10, 15, 26, 0.85); backdrop-filter: blur(15px); border-bottom: 1px solid rgba(212, 175, 55, 0.25); position: sticky; top: 0; z-index: 1000; }
        .logo { font-size: 22px; font-weight: 900; letter-spacing: 2px; color: #fff; }
        .logo span { background: linear-gradient(135deg, #00f2fe 0%, #d4af37 50%, #f3e5ab 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        
        nav { display: flex; gap: 30px; align-items: center; }
        nav a { color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 600; transition: 0.3s; text-transform: uppercase; letter-spacing: 0.8px; }
        nav a:hover, nav a.active { background: linear-gradient(135deg, #00f2fe, #d4af37); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        .container { max-width: 800px; margin: 60px auto; background: linear-gradient(145deg, rgba(15, 23, 42, 0.9), rgba(10, 15, 26, 0.95)); padding: 40px; border-radius: 20px; border: 1px solid rgba(0, 242, 254, 0.2); backdrop-filter: blur(12px); box-shadow: 0 20px 40px rgba(0,0,0,0.8); flex: 1; width: calc(100% - 40px); }
        h2 { background: linear-gradient(135deg, #00f2fe, #d4af37, #f3e5ab); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-align: center; margin-bottom: 10px; font-size: 32px; font-weight: 800; }
        p.subtitle { text-align: center; color: #94a3b8; margin-bottom: 30px; font-size: 14px; }

        .search-box { display: flex; gap: 12px; margin-bottom: 30px; }
        input[type="text"] { flex: 1; padding: 15px 18px; background: #0f172a; border: 1px solid #1e293b; color: #fff; border-radius: 12px; font-size: 15px; }
        input[type="text"]:focus { border-color: #00f2fe; outline: none; box-shadow: 0 0 15px rgba(0, 242, 254, 0.3); }
        
        button { background: linear-gradient(135deg, #00f2fe 0%, #4facfe 30%, #d4af37 100%); color: #06080e; border: none; padding: 0 30px; cursor: pointer; border-radius: 12px; font-weight: 900; font-size: 15px; text-transform: uppercase; transition: 0.3s; }
        button:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0, 242, 254, 0.5); }

        .result-card { background: #0f172a; border: 1px solid rgba(0, 242, 254, 0.3); border-radius: 14px; padding: 25px; margin-top: 20px; }
        .result-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top: 15px; }
        .result-item { background: rgba(255,255,255,0.02); padding: 12px 15px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05); }
        .result-item span { display: block; font-size: 12px; color: #94a3b8; margin-bottom: 4px; text-transform: uppercase; }
        .result-item strong { font-size: 15px; color: #fff; }
        
        .alert-notfound { background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); padding: 20px; border-radius: 12px; text-align: center; font-weight: 600; margin-top: 20px; }

        footer { background: #040508; border-top: 1px solid rgba(212, 175, 55, 0.15); padding: 30px 40px; text-align: center; color: #64748b; font-size: 13px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        footer a.hidden-admin { color: #334155; text-decoration: none; font-size: 11px; letter-spacing: 1px; transition: 0.3s; }
        footer a.hidden-admin:hover { background: linear-gradient(135deg, #00f2fe, #d4af37); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body>

<header>
    <div class="logo">BENGKEL<span>ACONG</span></div>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="layanan.php">Layanan</a>
        <a href="check-status.php" class="active">Cek Status</a>
        <a href="booking.php">Booking Servis</a>
    </nav>
</header>

<div class="container">
    <h2>Lacak Status Pengerjaan</h2>
    <p class="subtitle">Masukkan plat nomor kendaraan Anda untuk memantau progress servis secara real-time.</p>
    
    <form method="POST" action="">
        <div class="search-box">
            <input type="text" name="plat_nomor" required placeholder="Contoh: B 1234 ACN" value="<?php echo htmlspecialchars($_POST['plat_nomor'] ?? ''); ?>">
            <button type="submit" name="lacak">Lacak</button>
        </div>
    </form>

    <?php if ($pencarian_dilakukan): ?>
        <?php if ($hasil_pencarian): ?>
            <div class="result-card">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 12px;">
                    <h3 style="color: #00f2fe; font-size: 18px;">Status Servis Ditemukan</h3>
                    <span style="padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: bold;
                    background: <?php echo strtolower($hasil_pencarian['status']) === 'selesai' ? 'rgba(16,185,129,0.2)' : 'rgba(59,130,246,0.2)'; ?>;
                    color: <?php echo strtolower($hasil_pencarian['status']) === 'selesai' ? '#34d399' : '#60a5fa'; ?>;">
                        <?php echo htmlspecialchars($hasil_pencarian['status']); ?>
                    </span>
                </div>

                <div class="result-grid">
                    <div class="result-item">
                        <span>Nama Pemilik</span>
                        <strong><?php echo htmlspecialchars($hasil_pencarian['nama_pelanggan'] ?? '-'); ?></strong>
                    </div>
                    <div class="result-item">
                        <span>Nomor Telepon</span>
                        <strong><?php echo htmlspecialchars($hasil_pencarian['telepon'] ?? '-'); ?></strong>
                    </div>
                    <div class="result-item">
                        <span>Kendaraan & Plat</span>
                        <strong><?php echo htmlspecialchars($hasil_pencarian['merek_kendaraan'] ?? '-'); ?> (<?php echo htmlspecialchars($hasil_plat = $hasil_pencarian['plat_nomor'] ?? '-'); ?>)</strong>
                    </div>
                    <div class="result-item">
                        <span>Layanan Servis</span>
                        <strong><?php echo htmlspecialchars($hasil_pencarian['nama_layanan'] ?? '-'); ?></strong>
                    </div>
                    <div class="result-item">
                        <span>Tanggal Booking</span>
                        <strong><?php echo htmlspecialchars($hasil_pencarian['tanggal_booking'] ?? '-'); ?></strong>
                    </div>
                    <div class="result-item">
                        <span>Biaya Layanan</span>
                        <strong style="color: #34d399;">Rp <?php echo number_format($hasil_pencarian['harga'] ?? 0, 0, ',', '.'); ?></strong>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert-notfound">
                Tidak ditemukan data servis untuk plat nomor tersebut. Pastikan plat nomor diketik dengan benar atau lakukan booking terlebih dahulu.
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<footer>
    <div>&copy; 2026 BENGKELACONG. All rights reserved. Professional Vehicle Care.</div>
    <div><a href="admin_login.php" class="hidden-admin">🔒 Admin Portal</a></div>
</footer>

</body>
</html>