<?php
session_start();
require 'config.php';

// Validasi Login dan Role Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Logika Proses Hapus User
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $my_id = $_SESSION['id'] ?? 0;

    if ($id_hapus != $my_id) { 
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id_hapus]);
        header("Location: user_management.php");
        exit;
    }
}

// Ambil data user yang sedang login
$stmt_user = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt_user->execute([$_SESSION['username']]);
$user_data = $stmt_user->fetch();

// Ambil data aplikasi
$stmt_app = $pdo->query("SELECT * FROM settings LIMIT 1");
$app_data = $stmt_app->fetch();
$nama_web = $app_data['app_name'] ?? 'Pusat Manajemen Dokumen';
$userRole = $_SESSION['role'] ?? 'anggota';

// Ambil semua daftar user
$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola User - <?= htmlspecialchars($nama_web); ?></title>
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
            <li><a href="user_management.php" class="nav-link active"><i class="bi bi-people"></i> Kelola User</a></li>           
            <li><a href="log_aktivitas.php" class="nav-link"><i class="bi bi-clock-history"></i> Log Aktivitas</a></li>            
            <li><a href="settings.php" class="nav-link"><i class="bi bi-gear"></i> Pengaturan</a></li>
        </ul>

        <a href="profile.php" class="text-decoration-none text-white p-2 mb-3 rounded d-flex align-items-center" style="transition: 0.3s; background: rgba(255,255,255,0.1); display: flex !important;">
            <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white" 
                 style="width: 45px; height: 45px; min-width: 45px; border: 2px solid white; margin-right: 15px; overflow: hidden; background-size: cover; background-position: center; 
                 <?php if (!empty($user_data['foto_profil'])): ?> background-image: url('<?= $user_data['foto_profil']; ?>'); <?php endif; ?>">
                <?php if (empty($user_data['foto_profil'])): ?>
                    <span style="font-weight: bold; font-size: 1.2rem;"><?= strtoupper(substr($_SESSION['username'], 0, 1)); ?></span>
                <?php endif; ?>
            </div>
            <div style="display: flex; flex-direction: column; overflow: hidden; min-width: 0;">
                <span class="fw-bold text-truncate" style="font-size: 0.9rem;"><?= htmlspecialchars($_SESSION['username']); ?></span>
                <span style="font-size: 0.75rem; color: #ced4da;"><?= ucfirst($userRole); ?></span>
            </div>
        </a>
        <a href="logout.php" class="btn btn-danger w-100"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="text-dark fw-bold"><i class="bi bi-people"></i> Manajemen Pengguna</h3>
        </div>

        <div class="card shadow-sm p-4" style="border-radius: 15px;">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Username</th>
                            <th>Role</th>
                            <th>Terakhir Login</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $u): $my_id = $_SESSION['id'] ?? 0; ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($u['username']); ?></div>
                            </td>
                            <td>
                                <?php if ($u['role'] == 'admin'): ?>
                                    <span class="badge bg-danger px-3 py-2"><i class="bi bi-shield-lock"></i> Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-info text-white px-3 py-2"><i class="bi bi-person"></i> Anggota</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small"><?= $u['last_login'] ?? 'Belum pernah login'; ?></td>
                            <td class="text-center">
                                <?php if ($u['id'] != $my_id): ?>
                                    <a href="user_management.php?hapus=<?= $u['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger px-3" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                       <i class="bi bi-trash"></i> Hapus
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-light text-secondary border">Akun Anda</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>