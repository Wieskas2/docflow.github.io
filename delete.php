<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    die("Akses ditolak! Anda bukan admin.");
}
// Lanjutkan proses upload/delete di bawah sini...
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Cari file berdasarkan ID untuk mendapatkan path-nya
    $stmt = $pdo->prepare("SELECT file_path FROM documents WHERE id = ?");
    $stmt->execute([$id]);
    $doc = $stmt->fetch();

    if ($doc) {
        // Hapus file fisik dari folder uploads
        if (file_exists($doc['file_path'])) {
            unlink($doc['file_path']);
        }

        // Hapus data dari database
        $stmtDelete = $pdo->prepare("DELETE FROM documents WHERE id = ?");
        $stmtDelete->execute([$id]);

        header("Location: index.php?delete=success");
        exit();
    } else {
        echo "Dokumen tidak ditemukan.";
    }
} else {
    header("Location: index.php");
    exit();
}
?>