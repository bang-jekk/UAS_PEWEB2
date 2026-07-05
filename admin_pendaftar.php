<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: login_admin.php");
    exit();
}
require_once 'koneksi.php';

// Query Relasi (JOIN) 3 Tabel: enrollments, users, dan courses
$query = "SELECT enrollments.id AS id_daftar, users.nama_lengkap, users.email, 
                 courses.judul_kursus, enrollments.tanggal_daftar, enrollments.status_pembayaran 
          FROM enrollments 
          JOIN users ON enrollments.user_id = users.id 
          JOIN courses ON enrollments.course_id = courses.id 
          ORDER BY enrollments.id DESC";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Data Pendaftar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { darkbg: '#0f172a', cardbg: '#1e293b', neon: '#10b981' } } } }
    </script>
    <style>
        .glass-panel { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); }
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
        <a href="admin_kursus.php" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition">
            <i class="fas fa-book w-6"></i>
            <span class="font-medium">Kelola Kursus</span>
        </a>
        <!-- Data Pendaftar -->
        <a href="admin_pendaftar.php" class="flex items-center px-4 py-3 text-neon bg-neon/10 rounded-lg transition border border-neon/20">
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
        <header class="h-16 glass-panel border-b border-slate-700/50 flex items-center justify-between px-8 sticky top-0 z-10">
            <h1 class="text-xl font-bold text-white">Data Pendaftar Kursus</h1>
        </header>

        <div class="p-8">
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                <h2 class="text-lg font-semibold text-white">Laporan Data Pendaftar</h2>
                <div class="flex gap-3">
                    <a href="cetak_pdf_pendaftar.php" class="bg-red-500/20 text-red-400 border border-red-500/30 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-500 hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-file-pdf"></i> Cetak PDF (Lunas)
                    </a>
                </div>
            </div>

            <div class="glass-panel rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-slate-800/50 border-b border-slate-700/50">
                            <tr>
                                <th class="px-6 py-4 text-slate-300">Tgl Daftar</th>
                                <th class="px-6 py-4 text-slate-300">Nama Siswa</th>
                                <th class="px-6 py-4 text-slate-300">Kursus yang Diambil</th>
                                <th class="px-6 py-4 text-slate-300">Status</th>
                                <th class="px-6 py-4 text-slate-300 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50">
                            <?php if ($result->num_rows > 0) { while($row = $result->fetch_assoc()) { ?>
                                <tr class="hover:bg-slate-800/30 transition">
                                    <td class="px-6 py-4"><?= date('d M Y', strtotime($row['tanggal_daftar'])); ?></td>
                                    <td class="px-6 py-4 text-white font-medium">
                                        <?= htmlspecialchars($row['nama_lengkap']); ?> <br>
                                        <span class="text-xs text-slate-400"><?= htmlspecialchars($row['email']); ?></span>
                                    </td>
                                    <td class="px-6 py-4"><?= htmlspecialchars($row['judul_kursus']); ?></td>
                                    <td class="px-6 py-4">
                                        <?php if($row['status_pembayaran'] == 'pending'): ?>
                                            <span class="bg-yellow-500/20 text-yellow-500 px-3 py-1 rounded-full text-xs font-bold border border-yellow-500/30">Pending</span>
                                        <?php else: ?>
                                            <span class="bg-neon/20 text-neon px-3 py-1 rounded-full text-xs font-bold border border-neon/30">Lunas</span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- Kolom Aksi -->
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex gap-2 justify-center">
                                            <a href="ubah_status.php?id=<?= $row['id_daftar']; ?>" 
                                            class="inline-flex items-center justify-center text-blue-400 hover:text-white bg-blue-500/10 px-3 py-1.5 rounded text-xs transition border border-blue-500/30 hover:bg-blue-500">
                                                <i class="fas fa-sync-alt mr-1"></i> Ubah
                                            </a>
                                            <a href="hapus_pendaftar.php?id=<?= $row['id_daftar']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?');" 
                                            class="inline-flex items-center justify-center text-red-400 hover:text-white bg-red-500/10 px-3 py-1.5 rounded text-xs transition border border-red-500/30 hover:bg-red-500">
                                                <i class="fas fa-trash mr-1"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php } } else { ?>
                                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada pendaftar.</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

</body>
</html>