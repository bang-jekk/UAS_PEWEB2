<?php
// Konfigurasi Kredensial Database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kursus_komputer"; // Nama database kamu yang baru

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");
// Hitung jumlah data untuk statistik
$count_kursus = $conn->query("SELECT COUNT(*) as total FROM courses")->fetch_assoc()['total'];
$count_pendaftar = $conn->query("SELECT COUNT(*) as total FROM enrollments")->fetch_assoc()['total'];
$count_lunas = $conn->query("SELECT COUNT(*) as total FROM enrollments WHERE status_pembayaran = 'lunas'")->fetch_assoc()['total'];
// Komentari baris echo di bawah ini jika sudah sukses dites
// echo "Koneksi ke database db_kursus_komputer berhasil!";
?>