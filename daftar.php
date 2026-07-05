<?php
require_once 'koneksi.php';

// Ambil ID kursus dari URL
$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Cek apakah kursus ada di database
$query_course = "SELECT * FROM courses WHERE id = $course_id";
$result_course = $conn->query($query_course);

if ($result_course->num_rows == 0) {
    die("Error: Kursus tidak ditemukan!");
}
$course = $result_course->fetch_assoc();

$pesan = "";

// Proses jika tombol Daftar ditekan
if (isset($_POST['daftar'])) {
    $nama = $conn->real_escape_string($_POST['nama_lengkap']);
    $email = $conn->real_escape_string($_POST['email']);
    // Mengamankan password dengan enkripsi (Nilai plus buat UAS!)
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $tgl_daftar = date('Y-m-d');

    // 1. Cek apakah email sudah pernah terdaftar di tabel users
    $cek_user = $conn->query("SELECT id FROM users WHERE email = '$email'");
    
    if ($cek_user->num_rows > 0) {
        // Jika sudah ada, ambil ID user lama
        $user_data = $cek_user->fetch_assoc();
        $user_id = $user_data['id'];
    } else {
        // Jika belum ada, buat akun siswa baru di tabel users
        $query_user = "INSERT INTO users (nama_lengkap, email, password, role) VALUES ('$nama', '$email', '$password', 'siswa')";
        $conn->query($query_user);
        $user_id = $conn->insert_id; // Ambil ID yang baru saja terbuat
    }

    // 2. Catat pendaftaran ke tabel enrollments
    $query_enroll = "INSERT INTO enrollments (user_id, course_id, tanggal_daftar, status_pembayaran) 
                     VALUES ($user_id, $course_id, '$tgl_daftar', 'pending')";
    
    if ($conn->query($query_enroll) === TRUE) {
        $pesan = "<div class='bg-neon/20 border border-neon/50 text-neon px-4 py-3 rounded-lg mb-6 text-center'>Pendaftaran Berhasil! Silakan tunggu konfirmasi Admin.</div>";
    } else {
        $pesan = "<div class='bg-red-500/20 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-6 text-center'>Gagal mendaftar: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kursus | TechCourse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: { colors: { darkbg: '#0f172a', neon: '#10b981' } }
            }
        }
    </script>
    <style>
        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="bg-darkbg text-slate-300 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="glass-panel w-full max-w-lg rounded-2xl p-8 shadow-2xl relative overflow-hidden">
        <!-- Dekorasi Cahaya -->
        <div class="absolute top-[-50px] right-[-50px] w-32 h-32 bg-neon/20 rounded-full blur-[50px]"></div>

        <div class="text-center mb-8 relative z-10">
            <h1 class="text-2xl font-bold text-white mb-2">Form Pendaftaran</h1>
            <p class="text-slate-400 text-sm">Anda akan mendaftar ke kelas:</p>
            <div class="inline-block mt-3 bg-slate-800/80 border border-slate-700 px-4 py-2 rounded-lg text-neon font-bold">
                <?= htmlspecialchars($course['judul_kursus']); ?> 
                (Rp <?= number_format($course['harga'], 0, ',', '.'); ?>)
            </div>
        </div>

        <?= $pesan; ?>

        <form action="" method="POST" class="space-y-5 relative z-10">
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Email Aktif</label>
                <input type="email" name="email" required class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Buat Password Akun</label>
                <input type="password" name="password" required class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon transition">
            </div>
            <div class="pt-4">
                <button type="submit" name="daftar" class="w-full bg-neon text-darkbg py-3 rounded-lg font-bold hover:bg-emerald-400 transition shadow-[0_0_15px_rgba(16,185,129,0.3)]">Konfirmasi Pendaftaran</button>
            </div>
            <div class="text-center mt-4">
                <a href="index.php" class="text-sm text-slate-400 hover:text-white transition">Kembali ke Beranda</a>
            </div>
        </form>
    </div>

</body>
</html>