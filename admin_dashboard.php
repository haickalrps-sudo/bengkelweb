<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id_transaksi = mysqli_real_escape_string($conn, $_POST['id_transaksi']);
    $status_baru = mysqli_real_escape_string($conn, $_POST['status']);
    
    mysqli_query($conn, "UPDATE transaksi SET status = '$status_baru' WHERE id_transaksi = '$id_transaksi'");

    if (strtolower($status_baru) === 'selesai') {
        $cek_riwayat = mysqli_query($conn, "SELECT id_transaksi FROM riwayat_pengerjaan WHERE id_transaksi = '$id_transaksi'");
        
        if (mysqli_num_rows($cek_riwayat) == 0) {
            $q_cek = mysqli_query($conn, "SELECT t.*, l.nama_layanan, l.harga 
                                          FROM transaksi t 
                                          LEFT JOIN layanan l ON t.id_layanan = l.id_layanan 
                                          WHERE t.id_transaksi = '$id_transaksi'");
            if ($q_cek && $data = mysqli_fetch_assoc($q_cek)) {
                $nama = mysqli_real_escape_string($conn, $data['nama_pelanggan'] ?? 'Pelanggan');
                $telepon = mysqli_real_escape_string($conn, $data['telepon'] ?? '-');
                $kendaraan = mysqli_real_escape_string($conn, $data['merek_kendaraan'] ?? '-');
                $plat = mysqli_real_escape_string($conn, $data['plat_nomor'] ?? '-');
                $layanan = mysqli_real_escape_string($conn, $data['nama_layanan'] ?? '-');
                $harga = $data['harga'] ?? 0;
                $tanggal = mysqli_real_escape_string($conn, $data['tanggal_booking'] ?? '');

                @mysqli_query($conn, "INSERT INTO riwayat_pengerjaan (id_transaksi, nama_pelanggan, telepon, merek_kendaraan, plat_nomor, nama_layanan, harga, total_biaya, tanggal_booking) 
                                      VALUES ('$id_transaksi', '$nama', '$telepon', '$kendaraan', '$plat', '$layanan', '$harga', '$harga', '$tanggal')");
            }
        }
    }

    header("Location: admin_dashboard.php");
    exit();
}

$query_transaksi = "SELECT t.*, l.nama_layanan, l.harga 
                    FROM transaksi t 
                    LEFT JOIN layanan l ON t.id_layanan = l.id_layanan 
                    ORDER BY t.created_at DESC";
$result_transaksi = mysqli_query($conn, $query_transaksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BENGKELACONG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #06080e; color: #f1f5f9; display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #0f172a; position: fixed; height: 100vh; left: 0; top: 0; padding: 25px; border-right: 1px solid rgba(0,242,254,0.15); }
        .sidebar h2 { font-size: 20px; color: #fff; margin-bottom: 5px; }
        .sidebar h2 span { color: #00f2fe; }
        .sidebar a.logout { display: block; margin-top: 30px; color: #ff6b6b; text-decoration: none; font-weight: bold; }
        .main-content { margin-left: 260px; flex: 1; padding: 40px; background: #06080e; }
        .top-bar { margin-bottom: 30px; }
        .top-bar h1 { font-size: 24px; color: #fff; }
        .table-card { background: #0f172a; border: 1px solid rgba(0,242,254,0.2); border-radius: 12px; padding: 20px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 14px; border-bottom: 1px solid rgba(255,255,255,0.06); font-size: 14px; }
        th { color: #00f2fe; font-weight: 700; }
        .btn-simpan { background: linear-gradient(135deg, #00f2fe, #d4af37); border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: pointer; color: #06080e; }
        .btn-hapus { background-color: #ef4444; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>BENGKEL<span>ACONG</span></h2>
        <p style="font-size: 11px; color: #64748b; text-transform: uppercase;">Admin Panel</p>
        <a href="logout.php" class="logout">← Keluar Sistem</a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Daftar Antrean & Pesanan Servis</h1>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>PELANGGAN</th>
                        <th>KENDARAAN</th>
                        <th>LAYANAN</th>
                        <th>TANGGAL</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_transaksi && mysqli_num_rows($result_transaksi) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result_transaksi)): ?>
                        <?php $status_clean = strtolower(trim($row['status'] ?? 'proses')); ?>
                        <tr>
                            <td>#<?= $row['id_transaksi']; ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['nama_pelanggan'] ?? 'Pelanggan'); ?></strong><br>
                                <small style="color: #94a3b8;"><?= htmlspecialchars($row['telepon'] ?? '-'); ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['merek_kendaraan'] ?? '-'); ?><br>
                                <span style="color: #00f2fe; font-weight: 600;"><?= htmlspecialchars($row['plat_nomor'] ?? '-'); ?></span>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['nama_layanan'] ?? '-'); ?><br>
                                <small style="color: #34d399;">Rp <?= number_format($row['harga'] ?? 0, 0, ',', '.'); ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['tanggal_booking'] ?? '-'); ?></td>
                            <td>
                                <span style="padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold;
                                background: <?= $status_clean === 'selesai' ? 'rgba(16,185,129,0.2)' : 'rgba(59,130,246,0.2)'; ?>;
                                color: <?= $status_clean === 'selesai' ? '#34d399' : '#60a5fa'; ?>;">
                                    <?= htmlspecialchars($row['status'] ?? 'Proses'); ?>
                                </span>
                            </td>
                            <td>
                                <form action="" method="POST" style="display:inline-flex; gap:6px; align-items:center;">
                                    <input type="hidden" name="id_transaksi" value="<?= $row['id_transaksi']; ?>">
                                    <select name="status" style="padding: 6px; border-radius: 6px; background: #1e293b; color: #fff; border: 1px solid rgba(0,242,254,0.3);">
                                        <option value="Proses" <?= $status_clean === 'proses' ? 'selected' : ''; ?>>Proses</option>
                                        <option value="Selesai" <?= $status_clean === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn-simpan">Simpan</button>
                                </form>

                                <?php if ($status_clean === 'selesai'): ?>
                                    <a href="delete-booking.php?id=<?= $row['id_transaksi']; ?>" class="btn-hapus" onclick="return confirm('Hapus data transaksi ini?');">Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #94a3b8; padding: 30px;">Belum ada data antrean servis.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>