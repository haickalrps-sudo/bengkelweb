<?php
// Aktifkan pelaporan error untuk debugging jika terjadi kendala
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include 'koneksi.php';

$success = '';
$error_msg = '';

if (isset($_POST['submit_booking'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $id_layanan = mysqli_real_escape_string($conn, $_POST['id_layanan']);
    $merek_kendaraan = mysqli_real_escape_string($conn, $_POST['merek_kendaraan']);
    $plat_nomor = mysqli_real_escape_string($conn, $_POST['plat_nomor']);
    $tanggal_booking = mysqli_real_escape_string($conn, $_POST['tanggal_booking']);

    // Simpan langsung ke tabel transaksi tanpa menyentuh tabel users
    $query = "INSERT INTO transaksi (nama_pelanggan, telepon, id_layanan, plat_nomor, merek_kendaraan, tanggal_booking, status) 
              VALUES ('$nama', '$telepon', '$id_layanan', '$plat_nomor', '$merek_kendaraan', '$tanggal_booking', 'Proses')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Booking berhasil dikirim! Tim kami akan segera menyiapkan jadwal untuk Anda.";
    } else {
        $error_msg = "Gagal menyimpan database: " . mysqli_error($conn);
    }
}

// Ambil data layanan untuk pilihan select
$layanan_result = mysqli_query($conn, "SELECT * FROM layanan");
if (!$layanan_result) {
    $error_msg = "Gagal mengambil data layanan: " . mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Booking Servis - BENGKELACONG</title>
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

        .container { max-width: 700px; margin: 60px auto; background: linear-gradient(145deg, rgba(15, 23, 42, 0.9), rgba(10, 15, 26, 0.95)); padding: 50px; border-radius: 20px; border: 1px solid rgba(0, 242, 254, 0.2); backdrop-filter: blur(12px); box-shadow: 0 20px 40px rgba(0,0,0,0.8); flex: 1; width: calc(100% - 40px); }
        h2 { background: linear-gradient(135deg, #00f2fe, #d4af37, #f3e5ab); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-align: center; margin-bottom: 30px; font-size: 32px; font-weight: 800; }
        
        .form-group { margin-bottom: 22px; }
        label { display: block; margin-bottom: 8px; color: #94a3b8; font-size: 14px; font-weight: 600; letter-spacing: 0.5px; }
        input, select { width: 100%; padding: 15px 18px; background: #0f172a; border: 1px solid #1e293b; color: #fff; border-radius: 12px; font-size: 15px; transition: 0.3s; }
        input:focus, select:focus { border-color: #00f2fe; outline: none; box-shadow: 0 0 15px rgba(0, 242, 254, 0.3); }
        
        button { background: linear-gradient(135deg, #00f2fe 0%, #4facfe 30%, #d4af37 100%); color: #06080e; border: none; padding: 16px; width: 100%; cursor: pointer; border-radius: 12px; font-weight: 900; font-size: 16px; margin-top: 15px; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px; }
        button:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0, 242, 254, 0.5); }
        
        .success { background: rgba(40,167,69,0.15); color: #28a745; padding: 16px; border-radius: 10px; margin-bottom: 25px; text-align: center; font-weight: 700; border: 1px solid rgba(40,167,69,0.3); }
        .error { background: rgba(239,68,68,0.15); color: #ef4444; padding: 16px; border-radius: 10px; margin-bottom: 25px; text-align: center; font-weight: 700; border: 1px solid rgba(239,68,68,0.3); }

        footer { background: #040508; border-top: 1px solid rgba(212, 175, 55, 0.15); padding: 30px 40px; text-align: center; color: #64748b; font-size: 13px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        footer a.hidden-admin { color: #334155; text-decoration: none; font-size: 11px; letter-spacing: 1px; transition: 0.3s; }
        footer a.hidden-admin:hover { background: linear-gradient(135deg, #00f2fe, #d4af37); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        @media (max-width: 868px) {
            .menu-toggle { display: flex; }
            nav { position: fixed; top: 0; left: -280px; width: 260px; height: 100vh; background: linear-gradient(180deg, #0f172a, #06080e); flex-direction: column; align-items: flex-start; padding: 80px 30px 30px 30px; gap: 20px; border-right: 1px solid rgba(0, 242, 254, 0.25); box-shadow: 20px 0 50px rgba(0,0,0,0.9); transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1); z-index: 1050; }
            nav.active { left: 0; }
            nav a { width: 100%; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
            .container { padding: 25px; margin: 30px auto; }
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
        <a href="layanan.php">Layanan</a>
        <a href="check-status.php">Cek Status</a>
        <a href="booking.php" class="active">Booking Servis</a>
    </nav>
</header>

<div class="container">
    <h2>Form Booking Jadwal Servis</h2>
    
    <?php if($success): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if($error_msg): ?>
        <div class="error"><?php echo $error_msg; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama" required placeholder="Masukkan nama Anda...">
        </div>
        <div class="form-group">
            <label>Nomor WhatsApp / HP:</label>
            <input type="text" name="telepon" required placeholder="08xxxxxxxxxx">
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required placeholder="email@domain.com">
        </div>
        <div class="form-group">
            <label>Pilih Layanan:</label>
            <select name="id_layanan" required>
                <option value="">-- Pilih Jenis Layanan --</option>
                <?php if ($layanan_result && mysqli_num_rows($layanan_result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($layanan_result)): ?>
                        <option value="<?php echo $row['id_layanan']; ?>">
                            <?php echo htmlspecialchars($row['nama_layanan']); ?> (Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>)
                        </option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Merek & Tipe Kendaraan:</label>
            <input type="text" name="merek_kendaraan" required placeholder="Contoh: Honda Beat / Toyota Avanza">
        </div>
        <div class="form-group">
            <label>Plat Nomor Kendaraan:</label>
            <input type="text" name="plat_nomor" required placeholder="B 1234 ACN">
        </div>
        <div class="form-group">
            <label>Tanggal Rencana Kedatangan:</label>
            <input type="date" name="tanggal_booking" required>
        </div>
        <button type="submit" name="submit_booking">Konfirmasi Booking</button>
    </form>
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