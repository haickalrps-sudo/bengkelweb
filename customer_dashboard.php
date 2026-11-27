<?php
include 'koneksi.php';

// Cek apakah user sudah login dan benar-benar pelanggan
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pelanggan') {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// Proses jika pelanggan mengirim form booking
if (isset($_POST['booking'])) {
    $id_layanan = $_POST['id_layanan'];
    $plat_nomor = mysqli_real_escape_string($conn, $_POST['plat_nomor']);
    $merek_kendaraan = mysqli_real_escape_string($conn, $_POST['merek_kendaraan']);
    $tanggal_booking = $_POST['tanggal_booking'];

    $query = "INSERT INTO transaksi (id_user, id_layanan, plat_nomor, merek_kendaraan, tanggal_booking) 
              VALUES ('$id_user', '$id_layanan', '$plat_nomor', '$merek_kendaraan', '$tanggal_booking')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Booking servis berhasil dikirim!";
    } else {
        $error = "Gagal melakukan booking: " . mysqli_error($conn);
    }
}

// Ambil daftar layanan untuk pilihan dropdown
$layanan_result = mysqli_query($conn, "SELECT * FROM layanan");

// Ambil riwayat transaksi pelanggan ini
$riwayat_result = mysqli_query($conn, "SELECT t.*, l.nama_layanan, l.harga 
    FROM transaksi t 
    JOIN layanan l ON t.id_layanan = l.id_layanan 
    WHERE t.id_user = '$id_user' 
    ORDER BY t.created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pelanggan - Bengkel Online</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 900px; background: white; padding: 20px; border-radius: 8px; margin: auto; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        h2, h3 { color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #007bff; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 4px; }
        button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #007bff; color: white; }
        .alert-success { color: green; margin-bottom: 15px; font-weight: bold; }
        .logout { float: right; background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container">
    <a href="logout.php" class="logout">Logout</a>
    <h2>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h2>
    <p>Silakan buat jadwal booking servis atau cek status kendaraan Anda di bawah ini.</p>

    <?php if(isset($success)) echo "<p class='alert-success'>$success</p>"; ?>

    <h3>Form Booking Servis</h3>
    <form method="POST" action="">
        <div class="form-group">
            <label>Pilih Layanan Servis:</label>
            <select name="id_layanan" required>
                <option value="">-- Pilih Layanan --</option>
                <?php while($row = mysqli_fetch_assoc($layanan_result)): ?>
                    <option value="<?php echo $row['id_layanan']; ?>">
                        <?php echo $row['nama_layanan']; ?> (Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Merek / Tipe Kendaraan (Contoh: Honda Beat, Yamaha NMAX):</label>
            <input type="text" name="merek_kendaraan" required>
        </div>
        <div class="form-group">
            <label>Plat Nomor Kendaraan:</label>
            <input type="text" name="plat_nomor" required>
        </div>
        <div class="form-group">
            <label>Tanggal Rencana Servis:</label>
            <input type="date" name="tanggal_booking" required>
        </div>
        <button type="submit" name="booking">Kirim Booking Servis</button>
    </form>

    <h3 style="margin-top: 40px;">Riwayat Servis Kendaraan Saya</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Layanan</th>
            <th>Kendaraan</th>
            <th>Plat Nomor</th>
            <th>Tanggal</th>
            <th>Status</th>
        </tr>
        <?php 
        $no = 1;
        while($row = mysqli_fetch_assoc($riwayat_result)): 
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nama_layanan']; ?></td>
            <td><?php echo $row['merek_kendaraan']; ?></td>
            <td><?php echo $row['plat_nomor']; ?></td>
            <td><?php echo $row['tanggal_booking']; ?></td>
            <td><b><?php echo $row['status']; ?></b></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>