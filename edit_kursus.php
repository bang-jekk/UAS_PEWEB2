<?php
require_once 'koneksi.php';

$pesan_error = "";

// 1. Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 2. Proses jika tombol Update ditekan
if (isset($_POST['update'])) {
    $kode_kursus = $conn->real_escape_string($_POST['kode_kursus']);
    $judul_kursus = $conn->real_escape_string($_POST['judul_kursus']);
    $kategori = $conn->real_escape_string($_POST['kategori']);
    $harga = $conn->real_escape_string($_POST['harga']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);

    // Query UPDATE
    $query_update = "UPDATE courses SET 
                    kode_kursus = '$kode_kursus',
                    judul_kursus = '$judul_kursus',
                    kategori = '$kategori',
                    harga = '$harga',
                    deskripsi = '$deskripsi'
                    WHERE id = $id";

    if ($conn->query($query_update) === TRUE) {
        header("Location: admin_kursus.php");
        exit();
    } else {
        $pesan_error = "Gagal mengupdate data: " . $conn->error;
    }
}

// 3. Ambil data lama untuk ditampilkan di dalam form
$query_tampil = "SELECT * FROM courses WHERE id = $id";
$result = $conn->query($query_tampil);

// Jika datanya tidak ada di database, hentikan proses
if ($result->num_rows == 0) {
    die("Data kursus tidak ditemukan!");
}

// Ekstrak datanya ke dalam variabel $row
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kursus - Admin Panel</title>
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
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="admin_kursus.php" class="w-10 h-10 glass-panel rounded-full flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-700 transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold text-white">Edit Data Kursus</h1>
        </div>

        <?php if($pesan_error != ""): ?>
            <div class="bg-red-500/20 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-6">
                <?= $pesan_error; ?>
            </div>
        <?php endif; ?>

        <!-- Form Edit -->
        <div class="glass-panel rounded-xl p-6 md:p-8">
            <form action="" method="POST" class="space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Kode Kursus</label>
                        <!-- value="diisi dengan data dari database" -->
                        <input type="text" name="kode_kursus" required value="<?= htmlspecialchars($row['kode_kursus']); ?>" 
                               class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Kategori</label>
                        <select name="kategori" required class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition appearance-none">
                            <!-- Logika (Ternary Operator) untuk memilih otomatis (selected) kategori yang sesuai dengan database -->
                            <option value="Microsoft Office" <?= ($row['kategori'] == 'Microsoft Office') ? 'selected' : ''; ?>>Microsoft Office</option>
                            <option value="Desain berbasis Canva" <?= ($row['kategori'] == 'Desain berbasis Canva') ? 'selected' : ''; ?>>Desain berbasis Canva</option>
                            <option value="Koding" <?= ($row['kategori'] == 'Koding') ? 'selected' : ''; ?>>Koding</option>
                            <option value="Komputer Dasar" <?= ($row['kategori'] == 'Komputer Dasar') ? 'selected' : ''; ?>>Komputer Dasar</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Judul Kursus</label>
                    <input type="text" name="judul_kursus" required value="<?= htmlspecialchars($row['judul_kursus']); ?>" 
                           class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" required value="<?= htmlspecialchars($row['harga']); ?>" 
                           class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="4" required class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition"><?= htmlspecialchars($row['deskripsi']); ?></textarea>
                </div>

                <!-- Tombol Submit (Update) -->
                <div class="flex justify-end gap-4 pt-4 border-t border-slate-700/50">
                    <a href="admin_kursus.php" class="px-6 py-2.5 rounded-lg font-medium text-slate-300 hover:text-white hover:bg-slate-700 transition">Batal</a>
                    <button type="submit" name="update" class="bg-blue-500 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-blue-400 transition shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                        Update Data
                    </button>
                </div>

            </form>
        </div>
    </div>

</body>
</html>