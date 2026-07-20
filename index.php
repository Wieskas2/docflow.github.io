<?php

// Set zona waktu agar sinkron dengan waktu database
date_default_timezone_set('Asia/Jakarta'); 

require 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
// Tambahkan ini di bagian atas file, setelah session_start()
$stmt_user = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt_user->execute([$_SESSION['username']]);
$user_data = $stmt_user->fetch();

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// Update waktu last_login saat user mengakses halaman
$stmt_update = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE username = ?");
$stmt_update->execute([$_SESSION['username']]);

// Ambil data aplikasi
$stmt_app = $pdo->query("SELECT * FROM settings LIMIT 1"); 
$app_data = $stmt_app->fetch();
$nama_web = $app_data['app_name'] ?? 'Pusat Manajemen Dokumen (PMD)'; 
$userRole = $_SESSION['role'] ?? 'anggota';

// Logika Statistik
$total_dokumen = $pdo->query("SELECT COUNT(*) FROM documents")->fetchColumn();
$stmt_today = $pdo->query("SELECT COUNT(*) FROM documents WHERE DATE(uploaded_at) = CURDATE()");
$dokumen_hari_ini = $stmt_today->fetchColumn();

// Ambil 5 user terakhir yang aktif
$stmt_users = $pdo->query("SELECT username, last_login FROM users ORDER BY last_login DESC LIMIT 5");
$recent_users = $stmt_users->fetchAll();

// Ambil dokumen terupload
$documents = $pdo->query("SELECT * FROM documents ORDER BY uploaded_at DESC LIMIT 3")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($nama_web); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #212529; color: white; transition: 0.3s; }
        .nav-link { color: #adb5bd; }
        .nav-link:hover, .nav-link.active { color: white; background: #343a40; }
        .card { border-radius: 12px; border: none; }
        .clock-main { width: 100%; background: #0a0f1c; color: #9ca3af; padding: 20px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 25px; }
        .clock-time { font-size: 35px; color: #fff; font-weight: 600; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3 d-flex flex-column" style="width: 250px; flex-shrink: 0; min-height: 100vh; background: #212529; color: white;">
        <h5 class="mb-4 text-center"><?= htmlspecialchars($nama_web); ?></h5>
        
        <!-- Menu Utama -->
        <ul class="nav nav-pills flex-column mb-auto">
            <li><a href="index.php" class="nav-link active"><i class="bi bi-house"></i> Dashboard</a></li>
            <li><a href="dokumen.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Dokumen</a></li>   
            <?php if ($userRole == 'admin'): ?>
            <hr>
            <li><a href="create_admin.php" class="nav-link"><i class="bi bi-person-plus"></i> Buat Admin</a></li>
            <li><a href="user_management.php" class="nav-link"><i class="bi bi-people"></i> Kelola User</a></li>
            <li><a href="log_aktivitas.php" class="nav-link"><i class="bi bi-clock-history"></i> Log Aktivitas</a></li>
            <li><a href="settings.php" class="nav-link"><i class="bi bi-gear"></i> Pengaturan</a></li>
            <?php endif; ?>
        </ul>

        <!-- Profil -->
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

        <!-- Logout -->
        <a href="logout.php" class="btn btn-danger w-100"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="container-fluid p-4">
        <!-- Jam Digital -->
        <div class="clock-main">
            <div class="mb-2"><strong>Jam Digital</strong></div>
            <div style="display:flex; align-items:baseline; gap:10px;">
                <div class="clock-time" id="time">00:00</div>
                <div id="label-waktu" style="font-size: 18px;">--</div>
            </div>
            <div class="mt-2" style="font-size: 12px;"><span id="date"></span> - <span id="day"></span></div>
        </div>

        <h3>Selamat Datang di Dashboard</h3>

                <!-- Notifikasi -->
        <?php if (isset($_SESSION['notif'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $_SESSION['notif']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['notif']); // Hapus notifikasi setelah ditampilkan ?>
        <?php endif; ?>
        
    <!-- Statistik -->
    <div class="row g-4 mb-4">
        <!-- TOTAL DOKUMEN-->
        <div class="col-md-6">
            <div class="card shadow-sm"
                style="border:none;
                        border-radius:18px;
                        padding:20px;
                        transition:.3s;
                        cursor:pointer;">
                <div class="d-flex align-items-center">
                    <!-- Icon -->
                    <div style="
                        width:70px;
                        height:70px;
                        background:#F3ECFF;
                        border-radius:18px;
                        display:flex;
                        justify-content:center;
                        align-items:center;
                        margin-right:18px;">
                        <i class="bi bi-file-earmark-text-fill"
                        style="font-size:32px;color:#8B5CF6;"></i>
                    </div>
                    <!-- Informasi -->
                    <div>
                        <h6 style="
                            color:#6c757d;
                            margin-bottom:6px;
                            font-size:16px;">
                            Total Dokumen
                        </h6>
                        <h2 style="
                            font-weight:bold;
                            color:#8B5CF6;
                            margin:0;
                            font-size:38px;">
                            <?= $total_dokumen; ?>
                        </h2>
                    </div>
                </div>
            </div>
        </div>
        <!-- UPLOAD HARI INI-->
        <div class="col-md-6">
            <div class="card shadow-sm"
                style="border:none;
                        border-radius:18px;
                        padding:20px;
                        transition:.3s;
                        cursor:pointer;">
                <div class="d-flex align-items-center">
                    <!-- Icon -->
                    <div style="
                        width:70px;
                        height:70px;
                        background:#FFF4E5;
                        border-radius:18px;
                        display:flex;
                        justify-content:center;
                        align-items:center;
                        margin-right:18px;">
                        <i class="bi bi-archive-fill"
                        style="font-size:32px;color:#F59E0B;"></i>
                    </div>
                    <!-- Informasi -->
                    <div>
                        <h6 style="
                            color:#6c757d;
                            margin-bottom:6px;
                            font-size:16px;">
                            Upload Hari Ini
                        </h6>
                        <h2 style="
                            font-weight:bold;
                            margin:0;
                            color:#F59E0B;
                            font-size:38px;">
                            <?= $dokumen_hari_ini; ?>
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <div class="row">
            <!-- Tabel Dokumen -->
<div class="col-md-8">
    <div class="card shadow-sm border-0"
         style="border-radius:18px;">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center p-4 pb-2">
            <h5 class="fw-bold mb-0">
                Dokumen Baru Terupload 
            </h5>
            <a href="dokumen.php"
               class="text-decoration-none fw-semibold"
               style="font-size:14px;">
                Lihat Semua
            </a>
        </div>
        <div class="px-4 pb-3">
        <?php foreach($documents as $doc): ?>
            <?php
            // icon file
            $ext = strtolower(pathinfo($doc['filename'], PATHINFO_EXTENSION));
            if($ext=="pdf"){
                $icon="bi-file-earmark-pdf-fill";
                $bg="#FDECEC";
                $color="#EF4444";
            }

            ?>
            <!-- Item Dokumen -->
            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                <div class="d-flex align-items-center">
                    <!-- Icon -->
                    <div style="
                        width:30px;
                        height:30px;
                        border-radius:12px;
                        background:<?= $bg ?>;
                        display:flex;
                        justify-content:center;
                        align-items:center;
                        margin-right:15px;">
                        <i class="bi <?= $icon ?>"
                           style="font-size:26px;color:<?= $color ?>;"></i>
                    </div>
                    <!-- Nama File -->
                    <div>
                        <div style="font-weight:600;">
                            <?= htmlspecialchars($doc['filename']) ?>
                        </div>
                        <small class="text-muted">
                            <?= htmlspecialchars($doc['kategori']) ?>
                        </small>
                    </div>
                </div>
                <!-- Tanggal -->
                <small class="text-muted">
                    <?= date('d M Y',strtotime($doc['uploaded_at'])) ?>
                </small>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
    </div>
            <!-- Status User -->
            <div class="col-md-4">
                <div class="card shadow-sm p-4">
                    <h5 class="mb-3"><i class="bi bi-person-check"></i> Status User</h5>
                    <ul class="list-group list-group-flush">
                        <?php 
                        foreach($recent_users as $u): 
                            $is_current_user = ($u['username'] === $_SESSION['username']);
                            $last_login = strtotime($u['last_login']);
                            $diff = time() - $last_login;
                            if ($diff < 0) $diff = 0; 
                            
                            if ($is_current_user) $status = '<span class="badge bg-success">Aktif</span>';
                            elseif ($diff < 60) $status = $diff . ' detik yang lalu';
                            elseif ($diff < 3600) $status = floor($diff / 60) . ' menit yang lalu';
                            elseif ($diff < 86400) $status = floor($diff / 3600) . ' jam yang lalu';
                            else $status = floor($diff / 86400) . ' hari yang lalu';
                        ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= htmlspecialchars($u['username']); ?>
                            <small class="text-muted"><?= $status; ?></small>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const time = document.getElementById("time");
    const labelWaktu = document.getElementById("label-waktu");
    const date = document.getElementById("date");
    const day = document.getElementById("day");

    function pad(n) { return String(n).padStart(2, "0"); }

    const clock = () => {
        const now = new Date();
        let h = now.getHours();
        let m = now.getMinutes();
        if (h >= 4 && h < 11) labelWaktu.textContent = "Pagi";
        else if (h >= 11 && h < 15) labelWaktu.textContent = "Siang";
        else if (h >= 15 && h < 18) labelWaktu.textContent = "Sore";
        else labelWaktu.textContent = "Malam";
        time.textContent = `${pad(h)}:${pad(m)}`;
        date.textContent = now.toLocaleDateString("id-ID", { day: "numeric", month: "long", year: "numeric" });
        day.textContent = now.toLocaleDateString("id-ID", { weekday: "long" });
    };
    setInterval(clock, 1000);
    clock();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>