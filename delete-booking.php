<?php
// Aktifkan error reporting untuk debugging jika ada kendala
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Panggil file koneksi database
include 'koneksi.php';

// Cek apakah parameter ID ada di URL
if (isset($_GET['id'])) {
    $id_transaksi = mysqli_real_escape_string($conn, $_GET['id']);

    // Query untuk menghapus data berdasarkan id_transaksi
    $query = "DELETE FROM transaksi WHERE id_transaksi = '$id_transaksi'";
    
    if (mysqli_query($conn, $query)) {
        // Jika berhasil dihapus, arahkan kembali ke dashboard admin
        header("Location: admin_dashboard.php");
        exit();
    } else {
        // Jika query gagal, tampilkan pesan errornya
        echo "<div style='color: red; font-family: sans-serif; padding: 20px;'>";
        echo "<h3>Gagal Menghapus Data!</h3>";
        echo "<p>Pesan Error: " . mysqli_error($conn) . "</p>";
        echo "<a href='admin_dashboard.php'>Kembali ke Dashboard</a>";
        echo "</div>";
    }
} else {
    // Jika tidak ada ID, langsung kembalikan ke dashboard
    header("Location: admin_dashboard.php");
    exit();
}
?>