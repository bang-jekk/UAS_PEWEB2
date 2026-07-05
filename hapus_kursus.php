<?php
// Panggil koneksi
require_once 'koneksi.php';

// Cek apakah ada parameter 'id' yang dikirim lewat URL
if (isset($_GET['id'])) {
    // Ambil ID dan pastikan formatnya angka (integer) untuk keamanan
    $id = (int)$_GET['id'];

    // Jalankan query DELETE
    $query = "DELETE FROM courses WHERE id = $id";
    
    if ($conn->query($query) === TRUE) {
        // Jika berhasil dihapus, kembalikan ke halaman admin
        header("Location: admin_kursus.php");
        exit();
    } else {
        echo "Error menghapus data: " . $conn->error;
    }
} else {
    // Jika tidak ada ID, langsung kembalikan ke admin
    header("Location: admin_kursus.php");
    exit();
}
?>