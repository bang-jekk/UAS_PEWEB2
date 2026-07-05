<?php
// 1. Panggil koneksi database
require_once 'koneksi.php';

$pesan_error = "";

// 2. Cek apakah form sudah di-submit (tombol simpan ditekan)
if (isset($_POST['simpan'])) {
    // Ambil data dari form
    $kode_kursus_input = $_POST['kode_kursus'];
    $judul_kursus = $_POST['judul_kursus'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    // Keamanan dasar: Mencegah SQL Injection
    $kode_kursus_input = $conn->real_escape_string($kode_kursus_input);
    $judul_kursus = $conn->real_escape_string($judul_kursus);
    $kategori = $conn->real_escape_string($kategori);
    $harga = $conn->real_escape_string($harga);
    $deskripsi = $conn->real_escape_string($deskripsi);

    // 3. Auto-generate kode unik jika sudah ada yang duplikat
    $kode_kursus = $kode_kursus_input;
    $suffix = 1;
    
    while (true) {
        // Cek apakah kode sudah ada di database
        $check_query = "SELECT COUNT(*) as count FROM courses WHERE kode_kursus = '$kode_kursus'";
        $check_result = $conn->query($check_query);
        $check_row = $check_result->fetch_assoc();
        
        if ($check_row['count'] == 0) {
            // Kode belum ada, gunakan kode ini
            break;
        } else {
            // Kode sudah ada, tambahkan suffix
            $kode_kursus = $kode_kursus_input . '-' . str_pad($suffix, 3, '0', STR_PAD_LEFT);
            $suffix++;
        }
        
        // Keamanan: cegah infinite loop dengan maksimal 1000 suffix
        if ($suffix > 1000) {
            $pesan_error = "Error: Tidak bisa membuat kode unik. Terlalu banyak duplikat.";
            break;
        }
    }

    // 4. Jika tidak ada error, lakukan INSERT
    if (empty($pesan_error)) {
        // Query untuk Insert (Menambah data ke database)
        $query = "INSERT INTO courses (kode_kursus, judul_kursus, kategori, harga, deskripsi) 
                  VALUES ('$kode_kursus', '$judul_kursus', '$kategori', '$harga', '$deskripsi')";

        if ($conn->query($query) === TRUE) {
            header("Location: admin_kursus.php");
            exit();
        } else {
            $pesan_error = "Gagal menyimpan data: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kursus - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        darkbg: '#0f172a',
                        cardbg: '#1e293b',
                        neon: '#10b981',
                    }
                }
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
<body class="bg-darkbg text-slate-300 font-sans antialiased min-h-screen p-6 md:p-12">

    <div class="max-w-3xl mx-auto">
        <!-- Header Halaman -->
        <div class="flex items-center gap-4 mb-8">
            <a href="admin_kursus.php" class="w-10 h-10 glass-panel rounded-full flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-700 transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold text-white">Tambah Kursus Baru</h1>
        </div>

        <!-- Tampilkan pesan error jika query gagal -->
        <?php if($pesan_error != ""): ?>
            <div class="bg-red-500/20 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-6">
                <?= $pesan_error; ?>
            </div>
        <?php endif; ?>

        <!-- Form Tambah Data (Glass Card) -->
        <div class="glass-panel rounded-xl p-6 md:p-8">
            <form action="" method="POST" class="space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Input Kode Kursus -->
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Kode Kursus</label>
                        <input type="text" name="kode_kursus" required placeholder="Contoh: TKJ-001" 
                               class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition">
                    </div>
                    
                    <!-- Input Kategori -->
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Kategori</label>
                        <select name="kategori" required class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition appearance-none">
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <option value="Microsoft Office">Microsoft Office</option>
                            <option value="Desain berbasis Canva">Desain berbasis Canva</option>
                            <option value="Koding">Koding</option>
                            <option value="Komputer Dasar">Komputer Dasar</option>
                        </select>
                    </div>
                </div>

                <!-- Input Judul Kursus -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Judul Kursus</label>
                    <input type="text" name="judul_kursus" required placeholder="Contoh: Administrasi Infrastruktur Jaringan" 
                           class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition">
                </div>

                <!-- Input Harga -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" required placeholder="Cukup tulis angka, misal: 250000" 
                           class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition">
                    <p class="text-xs text-slate-500 mt-1">*Jangan gunakan titik atau koma.</p>
                </div>

                <!-- Input Deskripsi -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="4" required placeholder="Jelaskan secara singkat materi apa saja yang akan dipelajari..." 
                              class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition"></textarea>
                </div>

                <!-- Tombol Submit -->
                <div class="flex justify-end gap-4 pt-4 border-t border-slate-700/50">
                    <a href="admin_kursus.php" class="px-6 py-2.5 rounded-lg font-medium text-slate-300 hover:text-white hover:bg-slate-700 transition">Batal</a>
                    <button type="submit" name="simpan" class="bg-neon text-darkbg px-8 py-2.5 rounded-lg font-bold hover:bg-emerald-400 transition shadow-[0_0_15px_rgba(16,185,129,0.3)]">
                        Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>

</body>
</html>