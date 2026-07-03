<?php
session_start();
require 'config.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$message = "";
$alert_type = "alert-success";

if (isset($_POST['update_pass'])) {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];

    $stmt = $pdo->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->execute([$_SESSION['username']]);
    $user = $stmt->fetch();

    if (password_verify($old_pass, $user['password'])) {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
        $update->execute([$hashed, $_SESSION['username']]);
        $message = "Password berhasil diperbarui!";
        $alert_type = "alert-success";
    } else {
        $message = "Password lama salah!";
        $alert_type = "alert-danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Ganti Password - DocManager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(15px); border-radius: 25px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); max-width: 450px; width: 100%; margin: auto; }
        .input-group-text { background: transparent; border-right: none; }
    </style>
</head>
<body>
<div class="container">
    <div class="glass-card">
        <div class="text-center mb-4">
            <i class="bi bi-shield-lock-fill text-danger" style="font-size: 3rem;"></i>
            <h4 class="fw-bold mt-2">Keamanan Akun</h4>
        </div>

        <?php if($message) echo "<div class='alert $alert_type text-center'>$message</div>"; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold">PASSWORD LAMA</label>
                <input type="password" name="old_password" class="form-control rounded-pill" required>
            </div>
            <div class="mb-4">
                <label class="form-label text-muted small fw-bold">PASSWORD BARU</label>
                <input type="password" name="new_password" class="form-control rounded-pill" required>
            </div>
            <button type="submit" name="update_pass" class="btn btn-danger w-100 rounded-pill shadow">Simpan Password Baru</button>
            <a href="profile.php" class="btn btn-outline-secondary w-100 rounded-pill mt-3">Batal</a>
        </form>
    </div>
</div>
</body>
</html>