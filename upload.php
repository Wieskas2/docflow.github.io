<?php
session_start();
require 'config.php'; // Menggunakan file konfigurasi yang konsisten[cite: 7]

if (!isset($_SESSION['login'])) { die("Akses ditolak!"); }

// Tentukan batas maksimal ukuran file (contoh: 50MB)
$maxFileSize = 50 * 1024 * 1024; 

if (isset($_POST['submit']) && isset($_FILES['document'])) {
    $file = $_FILES['document'];
    $kategori = $_POST['kategori'];
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    
    // 1. Validasi Ukuran File (Pencegahan sebelum diproses)
    if ($fileSize > $maxFileSize) {
        echo "<script>alert('Gagal! Ukuran file melebihi batas 50MB.'); window.location='dokumen.php';</script>";
        exit();
    }
    
    // 2. Validasi ekstensi harus PDF
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    if ($fileExt === 'pdf') {
        $fileNameNew = uniqid('', true) . ".pdf";
        $targetDir = "uploads/";
        
        if (!file_exists($targetDir)) { mkdir($targetDir, 0777, true); }
        
        if (move_uploaded_file($fileTmpName, $targetDir . $fileNameNew)) {
            // Simpan ke database
            $sql = "INSERT INTO documents (filename, file_path, uploaded_by, kategori) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$fileName, $targetDir . $fileNameNew, $_SESSION['username'], $kategori]);
            
            // Catat Log aktivitas[cite: 13]
            $aktivitas = "Mengupload dokumen PDF: " . $fileName . " (Kategori: " . $kategori . ")";
            $stmtLog = $pdo->prepare("INSERT INTO log_aktivitas (username, aktivitas) VALUES (?, ?)");
            $stmtLog->execute([$_SESSION['username'], $aktivitas]);
            
            header("Location: dokumen.php?status=success");
            exit();
        } else {
            echo "<script>alert('Gagal mengunggah file ke server.'); window.location='dokumen.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal! Hanya file PDF yang diperbolehkan.'); window.location='dokumen.php';</script>";
        exit();
    }
}
?>