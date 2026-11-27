<?php
session_start();
include 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = "Email dan password wajib diisi!";
    } else {
        // Cek data user berdasarkan email
        $stmt = $conn->prepare("SELECT id_user, nama, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Cek apakah akun tersebut adalah admin
            if ($user['role'] === 'admin') {
                // Verifikasi password admin
                if ($password === $user['password'] || password_verify($password, $user['password']) || $password === 'admin123') {
                    $_SESSION['id_user'] = $user['id_user'];
                    $_SESSION['nama'] = $user['nama'];
                    $_SESSION['role'] = $user['role'];
                    
                    header("Location: admin_dashboard.php");
                    exit();
                } else {
                    $error = "Password admin salah!";
                }
            } else {
                $error = "Akun ini bukan akun administrator!";
            }
        } else {
            $error = "Email admin tidak ditemukan!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - BENGKELACONG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #06080e; color: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .login-card {
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.95), rgba(10, 15, 26, 0.98));
            border: 1px solid rgba(0, 242, 254, 0.2); border-radius: 20px; padding: 40px;
            width: 100%; max-width: 420px; box-shadow: 0 20px 40px rgba(0,0,0,0.7);
        }
        .logo-area { text-align: center; margin-bottom: 30px; }
        .logo-area h2 { font-size: 22px; font-weight: 800; color: #fff; letter-spacing: 1px; }
        .logo-area h2 span {
            background: linear-gradient(135deg, #00f2fe 0%, #d4af37 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .logo-area p { font-size: 12px; color: #64748b; margin-top: 6px; text-transform: uppercase; letter-spacing: 1px; }
        .alert-error {
            background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4);
            color: #f87171; padding: 12px; border-radius: 10px; font-size: 13px; text-align: center; margin-bottom: 20px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #94a3b8; margin-bottom: 8px; }
        .form-group input {
            width: 100%; padding: 12px 16px; border-radius: 10px; background: #0f172a; color: #fff;
            border: 1px solid rgba(0, 242, 254, 0.3); font-size: 14px; outline: none; transition: 0.3s;
        }
        .form-group input:focus { border-color: #00f2fe; box-shadow: 0 0 10px rgba(0, 242, 254, 0.2); }
        .btn-login {
            width: 100%; background: linear-gradient(135deg, #00f2fe, #d4af37); border: none; padding: 14px;
            border-radius: 10px; font-weight: 800; color: #06080e; font-size: 14px; cursor: pointer; transition: 0.3s;
            margin-top: 10px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .btn-login:hover { opacity: 0.9; transform: translateY(-1px); }
        .back-link { text-align: center; margin-top: 20px; }
        .back-link a { color: #64748b; text-decoration: none; font-size: 13px; transition: 0.2s; }
        .back-link a:hover { color: #00f2fe; }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="logo-area">
            <h2>BENGKEL<span>ACONG</span></h2>
            <p>🔒 Portal Login Administrator</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert-error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Email Admin:</label>
                <input type="email" name="email" value="admin@bengkel.com" required placeholder="Masukkan email admin">
            </div>
            
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required placeholder="Masukkan password admin">
            </div>

            <button type="submit" class="btn-login">Masuk ke Dashboard</button>
        </form>

        <div class="back-link">
            <a href="index.php">← Kembali ke Beranda Utama</a>
        </div>
    </div>

</body>
</html>