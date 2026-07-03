<?php
session_start();
require 'config.php';

// Validasi Login dan Role Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Inisialisasi variabel alert
$alert = "";

// Logika Pemrosesan Form (Self-Processing)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $app_name = $_POST['app_name'] ?? 'Pusat Manajemen Dokumen';
    $max_upload = $_POST['max_upload'] ?? 2;
    $maintenance = $_POST['maintenance'] ?? 0;

    try {
        $stmt_update = $pdo->prepare("UPDATE settings SET app_name = ?, max_upload = ?, maintenance = ?");
        $stmt_update->execute([$app_name, $max_upload, $maintenance]);
        $alert = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Pengaturan berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
    } catch (PDOException $e) {
        $alert = '<div class="alert alert-danger">Gagal memperbarui pengaturan: ' . $e->getMessage() . '</div>';
    }
}

// Ambil data user untuk profil sidebar
$stmt_user = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt_user->execute([$_SESSION['username']]);
$user_data = $stmt_user->fetch();

// Ambil data aplikasi terbaru
$stmt_app = $pdo->query("SELECT * FROM settings LIMIT 1");
$app_data = $stmt_app->fetch();
$nama_web = $app_data['app_name'] ?? 'Pusat Manajemen Dokumen';
$userRole = $_SESSION['role'] ?? 'anggota';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan - <?= htmlspecialchars($nama_web); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #212529; color: white; transition: 0.3s; }
        .nav-link { color: #adb5bd; }
        .nav-link:hover, .nav-link.active { color: white; background: #343a40; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3 d-flex flex-column" style="width: 250px; flex-shrink: 0; background: #212529; color: white;">
        <h5 class="mb-4 text-center"><?= htmlspecialchars($nama_web); ?></h5>
        <ul class="nav nav-pills flex-column mb-auto">
            <li><a href="index.php" class="nav-link"><i class="bi bi-house"></i> Dashboard</a></li>
            <li><a href="dokumen.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Dokumen</a></li>
            <hr>
            <li><a href="create_admin.php" class="nav-link"><i class="bi bi-person-plus"></i> Buat Admin</a></li>
            
            <li><a href="user_management.php" class="nav-link"><i class="bi bi-people"></i> Kelola User</a></li>
            <li><a href="log_aktivitas.php" class="nav-link"><i class="bi bi-clock-history"></i> Log Aktivitas</a></li>
            <li><a href="settings.php" class="nav-link active"><i class="bi bi-gear"></i> Pengaturan</a></li>
        </ul>
        <!-- Profil -->
<a href="profile.php" class="text-decoration-none text-white p-2 mb-3 rounded d-flex align-items-center" style="transition: 0.3s; background: rgba(255,255,255,0.1); display: flex !important;">
    
    <!-- Bagian Foto Profil / Inisial -->
    <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white" 
         style="width: 45px; height: 45px; min-width: 45px; border: 2px solid white; margin-right: 15px; overflow: hidden; background-size: cover; background-position: center; 
         <?php if (!empty($user_data['foto_profil'])): ?> background-image: url('<?= $user_data['foto_profil']; ?>'); <?php endif; ?>">
        
        <?php if (empty($user_data['foto_profil'])): ?>
            <span style="font-weight: bold; font-size: 1.2rem;"><?= strtoupper(substr($_SESSION['username'], 0, 1)); ?></span>
        <?php endif; ?>
    </div>
    
    <!-- Area Nama & Role -->
    <div style="display: flex; flex-direction: column; overflow: hidden; min-width: 0;">
        <span class="fw-bold text-truncate" style="font-size: 0.9rem;"><?= htmlspecialchars($_SESSION['username']); ?></span>
        <span style="font-size: 0.75rem; color: #ced4da;"><?= ucfirst($userRole); ?></span>
    </div>
</a>
        <a href="logout.php" class="btn btn-danger w-100"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="container-fluid p-4">
        <h3 class="text-dark fw-bold mb-3"><i class="bi bi-gear"></i> Pengaturan Aplikasi</h3>
        
        <?= $alert; // Menampilkan pesan notifikasi ?>

        <div class="card shadow-sm p-4" style="border-radius: 15px;">
            <form action="settings.php" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Aplikasi</label>
                    <input type="text" name="app_name" class="form-control" value="<?= htmlspecialchars($app_data['app_name'] ?? ''); ?>" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Batas Upload (MB)</label>
                        <input type="number" name="max_upload" class="form-control" value="<?= htmlspecialchars($app_data['max_upload'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Status Maintenance</label>
                        <select name="maintenance" class="form-select">
                            <option value="0" <?= (isset($app_data['maintenance']) && $app_data['maintenance'] == 0) ? 'selected' : ''; ?>>Normal (Aktif)</option>
                            <option value="1" <?= (isset($app_data['maintenance']) && $app_data['maintenance'] == 1) ? 'selected' : ''; ?>>Maintenance</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>