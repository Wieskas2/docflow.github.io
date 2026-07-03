<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'config.php'; // Menggunakan config yang sudah diperbarui

// Proses Upload Foto
$message = "";
if (isset($_POST['update_foto']) && isset($_FILES['foto'])) {
    $targetDir = "uploads/profiles/";
    if (!file_exists($targetDir)) { mkdir($targetDir, 0777, true); }
    
    $fileName = uniqid() . "_" . basename($_FILES["foto"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    
    $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    if (in_array($imageFileType, ['jpg', 'png', 'jpeg'])) {
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFilePath)) {
            $stmt = $pdo->prepare("UPDATE users SET foto_profil = ? WHERE username = ?");
            $stmt->execute([$targetFilePath, $_SESSION['username']]);
            $message = "Foto berhasil diperbarui!";
        }
    }
}

// Ambil data user
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - DocManager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .glass-card { background: rgba(255, 255, 255, 0.95); border-radius: 25px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); max-width: 450px; width: 100%; margin: auto; }
        .profile-img { width: 140px; height: 140px; object-fit: cover; border: 5px solid #fff; }
        .btn-modern { border-radius: 12px; padding: 12px; transition: 0.3s; }
    </style>
</head>
<body>

<div class="container">
    <div class="glass-card text-center shadow-lg border-0">
        <div class="position-relative d-inline-block mb-3">
            <img src="<?= !empty($user['foto_profil']) ? htmlspecialchars($user['foto_profil']) : 'default.png'; ?>" 
                 class="rounded-circle profile-img shadow-sm" alt="Foto Profil">
            <button class="btn btn-primary btn-sm rounded-circle position-absolute bottom-0 end-0 shadow-sm" 
                    onclick="document.getElementById('fileInput').click();">
                <i class="bi bi-camera-fill"></i>
            </button>
        </div>

        <form method="POST" enctype="multipart/form-data" class="d-none">
            <input type="file" name="foto" id="fileInput" onchange="this.form.submit()">
            <input type="hidden" name="update_foto" value="1">
        </form>
        
        <?php if($message) echo "<small class='text-success fw-bold d-block mb-2'>$message</small>"; ?>

        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-1"><?= htmlspecialchars($user['username']); ?></h4>
            <span class="badge bg-light text-primary border px-3 py-1 rounded-pill">
                <i class="bi bi-shield-check"></i> <?= htmlspecialchars($user['role']); ?>
            </span>
        </div>

        <div class="mb-4 p-3 bg-light rounded-4 text-start">
            <label class="text-muted small text-uppercase fw-bold"><i class="bi bi-clock-history"></i> Status Terakhir Aktif</label>
            <p class="mb-0 fw-semibold text-dark">
                <?php
                if (!empty($user['last_login'])) {
                    $last_active = strtotime($user['last_login']);
                    $now = time();
                    $diff = $now - $last_active;

                    if ($diff < 300) { // Jika aktif dalam 5 menit terakhir
                        echo '<span class="text-success"><i class="bi bi-circle-fill"></i> Sedang Aktif Sekarang</span>';
                    } else {
                        echo date('d M Y, H:i', $last_active);
                    }
                } else {
                    echo 'Belum pernah login';
                }
                ?>
            </p>
        </div>
        
        <div class="d-grid gap-2 px-3">
            <a href="edit_profile.php" class="btn btn-outline-dark btn-modern"><i class="bi bi-pencil-square"></i> Edit Nama</a>
            <a href="change_password.php" class="btn btn-outline-danger btn-modern"><i class="bi bi-lock-fill"></i> Ganti Password</a>
        </div>
        
        <div class="mt-4"><a href="index.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a></div>
    </div>
</div>
</body>
</html>