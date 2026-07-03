<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$db   = 'dms_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Ambil status dari kolom 'maintenance'
    $stmt_mode = $pdo->query("SELECT maintenance FROM settings LIMIT 1");
    $settings = $stmt_mode->fetch();
    $is_maintenance = ($settings['maintenance'] ?? 0) == 1;

    // LOGIKA PERBAIKAN:
    // Izinkan akses jika:
    // 1. Maintenance tidak aktif
    // 2. Atau sedang berada di maintenance.php
    // 3. Atau user adalah admin yang sudah login (berdasarkan session)
    // 4. Atau sedang melakukan request admin via URL (login.php?admin=true)
    
    $is_admin_session = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    $is_admin_url = isset($_GET['admin']);
    $is_maintenance_page = (basename($_SERVER['PHP_SELF']) === 'maintenance.php');
    $is_login_page = (basename($_SERVER['PHP_SELF']) === 'login.php');

    if ($is_maintenance && !$is_maintenance_page && !$is_admin_session && !$is_admin_url && !$is_login_page) {
        header("Location: maintenance.php");
        exit;
    }

    // Pencatatan waktu aktif user
    if (isset($_SESSION['username'])) {
        $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
    }
    
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>