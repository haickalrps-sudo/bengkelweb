<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama'] ?? '');
    $hp        = trim($_POST['hp'] ?? '');
    $kendaraan = trim($_POST['kendaraan'] ?? '');
    $id_layanan = trim($_POST['layanan'] ?? '');
    $tanggal   = trim($_POST['tanggal'] ?? '');

    if (empty($nama) || empty($hp) \vert{}\vert{} empty($kendaraan) || empty($id_layanan) \vert{}\vert{} empty($tanggal)) {
        echo json_encode(['status' => 'error', 'message' => 'Semua kolom formulir wajib diisi.']);
        exit;
    }

    // 1. Cek apakah nomor HP pelanggan sudah ada di tabel `users`
    $stmt_user =$conn->prepare("SELECT id_user FROM users WHERE telepon = ?");
    $stmt_user->bind_param("s", $hp);$stmt_user->execute();
    $result_user =$stmt_user->get_result();

    if ($result_user->num_rows > 0) {
        $row_user =$result_user->fetch_assoc();
        $id_user =$row_user['id_user'];
    } else {
        // Jika pelanggan baru, daftarkan ke tabel `users` TANPA kolom password
        $stmt_insert_user =$conn->prepare("INSERT INTO users (nama, telepon, email, role) VALUES (?, ?, ?, 'pelanggan')");
        $dummy_email = strtolower(str_replace(' ', '',$nama)) . rand(100, 999) . '@gmail.com';
        $stmt_insert_user->bind_param("sss", $nama,$hp, $dummy_email);$stmt_insert_user->execute();
        $id_user =$stmt_insert_user->insert_id;
        $stmt_insert_user->close();
    }
    $stmt_user->close();

    // 2. Masukkan data booking ke tabel `transaksi`
    $plat_nomor = "-"; 
    $stmt =$conn->prepare("INSERT INTO transaksi (id_user, id_layanan, plat_nomor, merek_kendaraan, catatan, tanggal_booking, status) VALUES (?, ?, ?, ?, '-', ?, 'Proses')");
    $stmt->bind_param("iisss", $id_user, $id_layanan,$plat_nomor, $kendaraan,$tanggal);

    if ($stmt->execute()) {
        $inserted_id =$stmt->insert_id;
        echo json_encode([
            'status' => 'success',
            'booking_id' => $inserted_id,
            'message' => "Pendaftaran servis atas nama $nama berhasil dicatat."
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data ke database transaksi.']);
    }

    $stmt->close();$conn->close();
}
?>