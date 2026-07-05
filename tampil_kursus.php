<?php
// 1. Panggil jalurnya dulu
require_once 'koneksi.php';

// 2. Baru jalankan query-nya
$query = "SELECT * FROM courses";
$result = $conn->query($query);

// ... lanjut dengan menampilkan datanya pakai HTML
?>