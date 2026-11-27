<?php 
require_once 'config.php'; 
$result = $conn->query("SELECT * FROM bookings ORDER BY id DESC"); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Daftar Antrean & Pesanan Servis</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #06080e; color: #fff; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 2rem 3%; }
        .container { max-width: 1200px; margin: 0 auto; }
        .card { background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(0, 242, 254, 0.2); border-radius: 16px; padding: 20px; overflow-x: auto; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 14px 12px; color: #00f2fe; font-size: 13px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        td { padding: 14px 12px; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 14px; vertical-align: middle; }
        .btn-simpan { background: linear-gradient(135deg, #00f2fe, #d4af37); border: none; padding: 7px 14px; border-radius: 6px; font-weight: bold; cursor: pointer; color: #06080e; font-size: 13px; transition: 0.2s; }
        .btn-simpan:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-hapus { background-color: #ef4444; color: white; padding: 7px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; display: inline-block; transition: 0.2s; }
        .btn-hapus:hover { background-color: #dc2626; }
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-top">
            <h2 style="font-size: 24px; font-weight: 800;">Daftar Antrean & Pesanan Servis Masuk</h2>
            <a href="index.php" style="background: rgba(255,255,255,0.1); color: #fff; padding: 0.5rem 1.2rem; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;">Kembali ke Web</a>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>PELANGGAN</th>
                        <th>KENDARAAN & PLAT</th>
                        <th>LAYANAN</th>
                        <th>JADWAL DATANG</th>
                        <th>STATUS CURRENT</th>
                        <th>UPDATE STATUS & AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <?php 
                        // Membersihkan string status dari spasi / perbedaan huruf kapital
                        $status_clean = strtolower(trim($row['status'])); 
                    ?>
                    <tr>
                        <td style="font-weight: bold;">#<?= $row['id']; ?></td>
                        <td>
                            <strong><?= htmlspecialchars($row['nama']); ?></strong><br>
                            <small style="color: #94a3b8;"><?= htmlspecialchars($row['hp']); ?></small>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['kendaraan']); ?><br>
                            <span style="color: #00f2fe; font-weight: 600;"><?= htmlspecialchars($row['plat'] ?? '-'); ?></span>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['layanan']); ?><br>
                            <small style="color: #00ff88;">Rp 150.000</small>
                        </td>
                        <td><?= $row['tanggal']; ?></td>
                        <td>
                            <span style="padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;
                            background: <?= $status_clean === 'selesai' ? 'rgba(16,185,129,0.2)' : 'rgba(59,130,246,0.2)'; ?>;
                            color: <?= $status_clean === 'selesai' ? '#34d399' : '#60a5fa'; ?>;">
                                <?= htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <!-- Form Update Status -->
                                <form action="update-status.php" method="POST" style="display: inline-flex; gap: 6px; align-items: center;">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <select name="status" style="padding: 6px 8px; border-radius: 6px; background: #0f172a; color: #fff; border: 1px solid rgba(0, 242, 254, 0.3); font-size: 13px;">
                                        <option value="Proses" <?= $status_clean === 'proses' ? 'selected' : ''; ?>>Proses</option>
                                        <option value="Selesai" <?= $status_clean === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn-simpan">Simpan</button>
                                </form>

                                <!-- Tombol Hapus (Muncul otomatis jika status Selesai) -->
                                <?php if ($status_clean === 'selesai'): ?>
                                    <a href="delete-booking.php?id=<?= $row['id']; ?>" 
                                       class="btn-hapus"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus data antrean #<?= $row['id']; ?> ini?');">
                                       Hapus
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>