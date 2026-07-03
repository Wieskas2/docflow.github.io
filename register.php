<?php
require 'config.php';

$message = "";
$messageClass = "";

if (isset($_POST['register'])) {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'anggota'; // Ditetapkan sebagai anggota

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$user, $pass, $role]);
        $message = "Registrasi berhasil! Silakan <a href='login.php'>Login</a>.";
        $messageClass = "alert-success";
    } catch (PDOException $e) {
        $message = "Gagal: Username sudah terpakai.";
        $messageClass = "alert-danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Daftar Anggota - DocManager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(15px); border-radius: 25px; padding: 40px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); width: 100%; max-width: 400px; }
    </style>
</head>
<body>

<div class="glass-card">
    <h3 class="text-center fw-bold mb-4">Daftar Anggota</h3>
    <?php if ($message): ?> <div class="alert <?= $messageClass ?>"><?= $message ?></div> <?php endif; ?>
    
    <form method="POST">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-4">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="register" class="btn btn-primary w-100">Daftar Sekarang</button>
    </form>
    <div class="text-center mt-3">
        <a href="login.php" class="text-decoration-none small">Kembali ke Login</a>
    </div>
</div>
</body>
</html>