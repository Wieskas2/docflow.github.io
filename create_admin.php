<?php
// Memanggil file konfigurasi database
require 'config.php';

// Memulai session
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Keamanan: Hanya admin yang boleh mengakses halaman ini
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Inisialisasi variabel untuk pesan
$message = "";
$messageClass = "";

// Proses pembuatan akun admin
if (isset($_POST['buat_akun'])) {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'admin'; 

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$user, $pass, $role]);
        
        // --- HANYA SET NOTIFIKASI, JANGAN LOGIN ---
        $_SESSION['notif'] = "Akun admin baru <strong>$user</strong> berhasil dibuat!";
        
        // Arahkan kembali ke dashboard (index.php) dengan akun admin Anda yang sekarang
        header("Location: index.php");
        exit; 
        
    } catch (PDOException $e) {
        $message = "Gagal: Username mungkin sudah terpakai.";
        $messageClass = "alert-danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Admin - DocManager</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { 
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
        }
        .glass-card { 
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(20px); 
            border-radius: 30px; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.2); 
            padding: 50px; 
            width: 100%; 
            max-width: 420px; 
        }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #ddd; }
        .btn-primary { background: #2575fc; border: none; padding: 12px; border-radius: 12px; font-weight: 600; transition: 0.3s; }
        .btn-primary:hover { background: #1a5ac8; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="glass-card">
    <div class="text-center mb-4">
        <i class="bi bi-shield-lock-fill text-primary" style="font-size: 3rem;"></i>
        <h3 class="fw-bold">Buat Akun Admin</h3>
        <p class="text-muted small">Tambah administrator baru ke dalam sistem</p>
    </div>
    
    <?php if ($message): ?>
        <div class="alert <?= $messageClass ?> border-0 shadow-sm text-center"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="fw-bold small text-secondary">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>
        <div class="mb-4">
            <label class="fw-bold small text-secondary">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        
        <button type="submit" name="buat_akun" class="btn btn-primary w-100 shadow">Buat Akun Admin</button>
    </form>
    
    <div class="text-center mt-4">
        <a href="index.php" class="text-decoration-none text-secondary small">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

</body>
</html>