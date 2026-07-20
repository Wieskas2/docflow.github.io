<?php
require 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Tambahkan ini di bagian atas file, setelah session_start()
$stmt_user = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt_user->execute([$_SESSION['username']]);
$user_data = $stmt_user->fetch();

// 1. Validasi Keamanan: Pastikan sudah login[cite: 16]
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil Setting aplikasi dan Role dari session[cite: 16]
$stmt_app = $pdo->query("SELECT * FROM settings LIMIT 1");
$app_data = $stmt_app->fetch();
$nama_web = $app_data['app_name'] ?? 'Dashboard';
$userRole = $_SESSION['role'] ?? 'anggota';

// 2. Logika Pencarian & Filter Kategori[cite: 16]
$search = $_GET['q'] ?? '';
$kategori_filter = $_GET['kategori'] ?? '';

$query = "SELECT * FROM documents WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND filename LIKE :search";
    $params['search'] = "%$search%";
}

if (!empty($kategori_filter)) {
    $query .= " AND kategori = :kategori";
    $params['kategori'] = $kategori_filter;
}

$query .= " ORDER BY uploaded_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$documents = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dokumen - <?= htmlspecialchars($nama_web); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f0f2f5;
        }

        .sidebar {
            min-height: 100vh;
            background: #212529;
            color: white;
            transition: 0.3s;
        }

        .nav-link {
            color: #adb5bd;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white;
            background: #343a40;
        }

        .card {
            border-radius: 15px;
            border: none;
        }
    </style>
</head>

<body>

    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3 d-flex flex-column"
            style="width: 250px; flex-shrink: 0; min-height: 100vh; background: #212529; color: white;">
            <h5 class="mb-4 text-center"><?= htmlspecialchars($nama_web); ?></h5>

            <!-- Menu Utama -->
            <ul class="nav nav-pills flex-column mb-auto">
                <li><a href="index.php" class="nav-link"><i class="bi bi-house"></i> Dashboard</a></li>
                <li><a href="dokumen.php" class="nav-link active"><i class="bi bi-file-earmark-text"></i> Dokumen</a>
                </li>

                <?php if ($userRole == 'admin'): ?>
                    <hr>
                    <!-- Tambahkan baris di bawah ini -->
                    <li><a href="create_admin.php" class="nav-link"><i class="bi bi-person-plus"></i> Buat Admin</a></li>

                    <li><a href="user_management.php" class="nav-link"><i class="bi bi-people"></i> Kelola User</a></li>
                    <li><a href="log_aktivitas.php" class="nav-link"><i class="bi bi-clock-history"></i> Log Aktivitas</a>
                    </li>
                    <li><a href="settings.php" class="nav-link"><i class="bi bi-gear"></i> Pengaturan</a></li>
                <?php endif; ?>
            </ul>

            <!-- Profil -->
            <a href="profile.php" class="text-decoration-none text-white p-2 mb-3 rounded d-flex align-items-center"
                style="transition: 0.3s; background: rgba(255,255,255,0.1); display: flex !important;">

                <!-- Bagian Foto Profil / Inisial -->
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white"
                    style="width: 45px; height: 45px; min-width: 45px; border: 2px solid white; margin-right: 15px; overflow: hidden; background-size: cover; background-position: center; 
         <?php if (!empty($user_data['foto_profil'])): ?> background-image: url('<?= $user_data['foto_profil']; ?>'); <?php endif; ?>">

                    <?php if (empty($user_data['foto_profil'])): ?>
                        <span
                            style="font-weight: bold; font-size: 1.2rem;"><?= strtoupper(substr($_SESSION['username'], 0, 1)); ?></span>
                    <?php endif; ?>
                </div>

                <!-- Area Nama & Role -->
                <div style="display: flex; flex-direction: column; overflow: hidden; min-width: 0;">
                    <span class="fw-bold text-truncate"
                        style="font-size: 0.9rem;"><?= htmlspecialchars($_SESSION['username']); ?></span>
                    <span style="font-size: 0.75rem; color: #ced4da;"><?= ucfirst($userRole); ?></span>
                </div>
            </a>
            <!-- Logout -->
            <a href="logout.php" class="btn btn-danger w-100"><i class="bi bi-box-arrow-left"></i> Logout</a>
        </div>

        <!-- Konten Utama -->
        <div class="container-fluid p-4">
            <h3>Upload Dokumen</h3>

            <div class="card p-4 mb-4 shadow-sm">
                <h5 class="mb-3 text-secondary"><i class="bi bi-file-earmark-pdf-fill"></i> Upload Dokumen PDF</h5>
                <form action="upload.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5"><input type="file" name="document" class="form-control rounded-pill"
                                accept=".pdf" required></div>
                        <div class="col-md-4">
                            <select name="kategori" class="form-select rounded-pill" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Surat Keputusan (SK)">Surat Keputusan (SK)</option>
                                <option value="Surat Tugas">Surat Tugas</option>
                                <option value="Surat Edaran">Surat Edaran</option>
                                <option value="Surat Undangan (Dinas)">Surat Undangan (Dinas)</option>
                                <option value="Surat Permohonan">Surat Permohonan</option>
                                <option value="Surat Perjanjian / Kontrak">Surat Perjanjian / Kontrak</option>
                                <option value="Surat Perjalanan Dinas (SPPD)">Surat Perjalanan Dinas (SPPD)</option>
                            </select>
                        </div>
                        <div class="col-md-3"><button type="submit" name="submit"
                                class="btn btn-primary w-100 rounded-pill"><i class="bi bi-upload"></i> Upload</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card shadow p-4">
                <div class="mb-3">
                    <h5 class="mb-3">Daftar Dokumen</h5>
                    <form action="dokumen.php" method="GET" class="row g-2 align-items-center">
                        <div class="col-auto">
                            <input type="text" name="q" class="form-control rounded-pill"
                                placeholder="Cari nama file..." value="<?= htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-auto">
                            <select name="kategori" class="form-select rounded-pill">
                                <option value="">-- Semua Kategori --</option>
                                <?php
                                $opsi = ["Surat Keputusan (SK)", "Surat Tugas", "Surat Edaran", "Surat Undangan (Dinas)", "Surat Permohonan", "Surat Perjanjian / Kontrak", "Surat Perjalanan Dinas (SPPD)"];
                                foreach ($opsi as $opt): ?>
                                    <option value="<?= $opt; ?>" <?= ($kategori_filter == $opt) ? 'selected' : ''; ?>>
                                        <?= $opt; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-secondary rounded-pill"><i class="bi bi-search"></i>
                                Cari</button>
                            <a href="dokumen.php" class="btn btn-outline-secondary rounded-pill">Reset</a>
                        </div>
                    </form>
                </div>

                <table class="table table-hover align-middle mt-3">
                    <thead class="table-light">
                        <tr>
                            <th>Nama File</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($documents) > 0):
                            foreach ($documents as $doc): ?>
                                <tr>
                                    <td><i class="bi bi-file-earmark-pdf text-danger"></i>
                                        <?= htmlspecialchars($doc['filename']); ?></td>
                                    <td>
                                        <?php
                                        // Menentukan warna badge berdasarkan kategori
                                        switch ($doc['kategori']) {
                                            case "Surat Keputusan (SK)":
                                                $badgeStyle = "background:#DFF5E8;color:#198754;";
                                                break;
                                            case "Surat Tugas":
                                                $badgeStyle = "background:#E8F0FE;color:#2563EB;";
                                                break;
                                            case "Surat Edaran":
                                                $badgeStyle = "background:#F3ECFF;color:#7C3AED;";
                                                break;
                                            case "Surat Undangan (Dinas)":
                                                $badgeStyle = "background:#FFF4E5;color:#F59E0B;";
                                                break;
                                            case "Surat Permohonan":
                                                $badgeStyle = "background:#FFE5EC;color:#E91E63;";
                                                break;
                                            case "Surat Perjanjian / Kontrak":
                                                $badgeStyle = "background:#E8F8F5;color:#009688;";
                                                break;
                                            case "Surat Perjalanan Dinas (SPPD)":
                                                $badgeStyle = "background:#F1F3F5;color:#495057;";
                                                break;
                                            default:
                                                $badgeStyle = "background:#ECECEC;color:#555;";
                                        }
                                        ?>
                                        <span class="badge rounded-pill"
                                            style="<?= $badgeStyle ?> padding:8px 14px; font-weight:500;">
                                            <?= htmlspecialchars($doc['kategori']); ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y', strtotime($doc['uploaded_at'])); ?></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#previewModal"
                                            onclick="document.getElementById('pdfFrame').src='<?= htmlspecialchars($doc['file_path']); ?>'">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <a href="<?= htmlspecialchars($doc['file_path']); ?>"
                                            class="btn btn-sm btn-info text-white" download><i class="bi bi-download"></i></a>
                                        <?php if ($userRole == 'admin'): ?>
                                            <a href="delete.php?id=<?= $doc['id']; ?>" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus dokumen ini?')"><i
                                                    class="bi bi-trash"></i></a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada dokumen ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Preview -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <iframe id="pdfFrame" src="" width="100%" height="500px" style="border: none;"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>