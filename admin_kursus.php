<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: login_admin.php");
    exit();
}
require_once 'koneksi.php';
// 1. Panggil koneksi database
require_once 'koneksi.php';

// 2. Ambil data dari tabel courses (diurutkan dari yang terbaru)
$query = "SELECT * FROM courses ORDER BY id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Kelola Kursus</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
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
        /* Dark Mode (Default) */
        :root {
            color-scheme: dark;
        }

        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        /* Light Mode */
        body.light-mode {
            color-scheme: light;
        }
        body.light-mode {
            @apply bg-slate-100 text-slate-800;
        }
        body.light-mode .glass-panel {
            background: rgba(226, 232, 240, 0.9);
            border: 1px solid rgba(100, 116, 139, 0.2);
        }
        body.light-mode .text-white {
            @apply text-slate-900;
        }
        body.light-mode .text-slate-300 {
            @apply text-slate-700;
        }
        body.light-mode .text-slate-400 {
            @apply text-slate-600;
        }
        body.light-mode .text-slate-500 {
            @apply text-slate-700;
        }
        body.light-mode .bg-darkbg {
            @apply bg-slate-100;
        }
        body.light-mode .bg-cardbg {
            @apply bg-slate-200;
        }
        body.light-mode .bg-slate-800 {
            @apply bg-slate-200;
        }
        body.light-mode .bg-slate-800\/50 {
            @apply bg-slate-200;
        }
        body.light-mode .bg-slate-800\/30 {
            @apply bg-slate-200/50;
        }
        body.light-mode .border-slate-700 {
            @apply border-slate-300;
        }
        body.light-mode .border-slate-700\/50 {
            @apply border-slate-300;
        }
        body.light-mode .divide-slate-700 {
            @apply divide-slate-300;
        }

        .theme-toggle {
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        .theme-toggle:hover {
            background: rgba(16, 185, 129, 0.1);
        }
    </style>
</head>
<body class="bg-darkbg text-slate-300 font-sans antialiased flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 glass-panel border-r border-slate-700/50 flex flex-col hidden md:flex">
        <div class="h-16 flex items-center px-6 border-b border-slate-700/50">
            <span class="text-neon font-bold text-2xl mr-2">&lt;/&gt;</span>
            <span class="font-bold text-lg text-white tracking-wider">AdminPanel</span>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <!-- Dashboard yang bisa diklik -->
            <a href="dashboard.php" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition">
                <i class="fas fa-chart-line w-6"></i>
                <span class="font-medium">Dashboard</span>
            </a>
            <!-- Kelola Kursus -->
            <a href="admin_kursus.php" class="flex items-center px-4 py-3 text-neon bg-neon/10 rounded-lg transition border border-neon/20">
                <i class="fas fa-book w-6"></i>
                <span class="font-medium">Kelola Kursus</span>
            </a>
            <!-- Data Pendaftar -->
            <a href="admin_pendaftar.php" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition">
                <i class="fas fa-users w-6"></i>
                <span class="font-medium">Data Pendaftar</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-700/50">
            <!-- Tombol Logout -->
            <a href="logout.php" class="flex items-center px-4 py-2 text-red-400 hover:text-red-300 hover:bg-red-400/10 rounded-lg transition">
                <i class="fas fa-sign-out-alt w-6"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-y-auto">
        <!-- Header -->
        <header class="h-16 glass-panel border-b border-slate-700/50 flex items-center justify-between px-8 z-10 sticky top-0">
            <h1 class="text-xl font-bold text-white">Manajemen Kursus</h1>
            <div class="flex items-center gap-4">
                <span class="text-sm">Halo, <span class="text-neon font-semibold">Administrator</span></span>
            </div>
        </header>

        <!-- Content Area -->
        <div class="p-8">
            <!-- Aksi & Tombol Tambah -->
            <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                <div class="relative w-full sm:w-64">
                    <i class="fas fa-search absolute left-3 top-3 text-slate-500"></i>
                    <input type="text" placeholder="Cari kursus..." class="w-full bg-cardbg border border-slate-700 rounded-lg pl-10 pr-4 py-2 text-sm text-white focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition">
                </div>
                
                <a href="tambah_kursus.php" class="w-full sm:w-auto bg-neon text-darkbg px-4 py-2 rounded-lg font-bold hover:bg-emerald-400 transition flex items-center justify-center gap-2 shadow-[0_0_15px_rgba(16,185,129,0.3)]">
                    <i class="fas fa-plus"></i> Tambah Kursus
                </a>
            </div>

            <!-- Tabel Data Kursus -->
            <div class="glass-panel rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-slate-800/50 border-b border-slate-700/50">
                            <tr>
                                <th class="px-6 py-4 font-semibold text-slate-300">Kode</th>
                                <th class="px-6 py-4 font-semibold text-slate-300">Judul Kursus</th>
                                <th class="px-6 py-4 font-semibold text-slate-300">Kategori</th>
                                <th class="px-6 py-4 font-semibold text-slate-300">Harga</th>
                                <th class="px-6 py-4 font-semibold text-slate-300 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50">
                            <?php
                            // 3. Cek apakah ada data di dalam tabel
                            if ($result->num_rows > 0) {
                                // 4. Looping data
                                while($row = $result->fetch_assoc()) {
                            ?>
                                <tr class="hover:bg-slate-800/30 transition">
                                    <td class="px-6 py-4">
                                        <span class="bg-slate-800 text-slate-300 px-2 py-1 rounded text-xs font-mono border border-slate-600">
                                            <?= htmlspecialchars($row['kode_kursus']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-white font-medium">
                                        <?= htmlspecialchars($row['judul_kursus']); ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?= htmlspecialchars($row['kategori']); ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <!-- Format angka menjadi format Rupiah -->
                                        Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <!-- Tombol Edit & Hapus (URL disertakan ID kursus) -->
                                        <a href="edit_kursus.php?id=<?= $row['id']; ?>" class="inline-block text-blue-400 hover:text-blue-300 bg-blue-500/10 p-2 rounded-lg mr-2 transition">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="hapus_kursus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus kursus ini?');" class="inline-block text-red-400 hover:text-red-300 bg-red-500/10 p-2 rounded-lg transition">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php
                                } // Tutup kurung while
                            } else {
                            ?>
                                <!-- Tampilan jika database masih kosong -->
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                        <i class="fas fa-folder-open text-3xl mb-3 block opacity-50"></i>
                                        Belum ada data kursus. Silakan tambah data baru.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

</body>
</html>