<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: login_admin.php");
    exit();
}

require_once 'koneksi.php';

// Cek apakah ID diberikan
if (isset($_GET['id'])) {
    $id = $conn->real_escape_string($_GET['id']);
    
    // Query untuk menghapus data enrollment berdasarkan ID
    $query = "DELETE FROM enrollments WHERE id = '$id'";
    
    if ($conn->query($query) === TRUE) {
        header("Location: admin_pendaftar.php?success=Data berhasil dihapus");
    } else {
        header("Location: admin_pendaftar.php?error=Gagal menghapus data: " . $conn->error);
    }
} else {
    header("Location: admin_pendaftar.php?error=ID tidak ditemukan");
}
exit();
?>
