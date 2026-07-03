<?php
session_start();
require 'config.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$message = "";
if (isset($_POST['update_user'])) {
    $new_user = $_POST['username'];
    $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE username = ?");
    $stmt->execute([$new_user, $_SESSION['username']]);
    $_SESSION['username'] = $new_user;
    $message = "Username berhasil diperbarui!";
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Profil - DocManager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(15px); border-radius: 25px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); max-width: 400px; width: 100%; margin: auto; }
        .btn-modern { border-radius: 50px; transition: 0.3s; }
    </style>
</head>
<body>
<div class="container">
    <div class="glass-card">
        <h4 class="mb-4 text-center fw-bold"><i class="bi bi-pencil-square text-primary"></i> Edit Profil</h4>
        <?php if($message) echo "<div class='alert alert-success text-center'>$message</div>"; ?>
        <form method="POST">
            <div class="mb-4">
                <label class="form-label text-muted fw-bold">Username Baru</label>
                <input type="text" name="username" class="form-control rounded-pill" value="<?= htmlspecialchars($user['username']); ?>" required>
            </div>
            <button type="submit" name="update_user" class="btn btn-primary w-100 btn-modern shadow">Simpan Perubahan</button>
            <a href="profile.php" class="btn btn-outline-dark w-100 btn-modern mt-3">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>