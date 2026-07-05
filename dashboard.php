<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: login_admin.php");
    exit();
}
require_once 'koneksi.php';

// Hitung statistik
$total_kursus = $conn->query("SELECT COUNT(*) as total FROM courses")->fetch_assoc()['total'];
$total_pendaftar = $conn->query("SELECT COUNT(*) as total FROM enrollments")->fetch_assoc()['total'];
$total_lunas = $conn->query("SELECT COUNT(*) as total FROM enrollments WHERE status_pembayaran = 'lunas'")->fetch_assoc()['total'];
$total_pending = $total_pendaftar - $total_lunas;

// Data untuk Pie Chart (Status Pembayaran)
$pie_data = [
    'labels' => ['Lunas', 'Pending'],
    'data' => [$total_lunas, $total_pending],
    'colors' => ['#10b981', '#f59e0b']
];

// Data untuk Bar Chart (Jumlah Pendaftar per Kursus)
$bar_query = "SELECT courses.judul_kursus, COUNT(enrollments.id) as total_pendaftar
              FROM courses
              LEFT JOIN enrollments ON courses.id = enrollments.course_id
              GROUP BY courses.id, courses.judul_kursus
              ORDER BY total_pendaftar DESC
              LIMIT 8";
$bar_result = $conn->query($bar_query);

$bar_labels = [];
$bar_data = [];
while ($row = $bar_result->fetch_assoc()) {
    $bar_labels[] = substr($row['judul_kursus'], 0, 20) . '...';
    $bar_data[] = $row['total_pendaftar'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TechCourse</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
        .stat-card {
            background: linear-gradient(135deg, rgba(30,41,59,0.9) 0%, rgba(15,23,42,0.9) 100%);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(16, 185, 129, 0.5);
        }
        .chart-container {
            position: relative;
            width: 100%;
            height: 100%;
            min-height: 350px;
        }
        .pie-chart-wrapper {
            position: relative;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            aspect-ratio: 1 / 1;
        }
        .pie-chart-wrapper canvas {
            display: block !important;
            width: 100% !important;
            height: 100% !important;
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
            <!-- Dashboard -->
            <a href="dashboard.php" class="flex items-center px-4 py-3 text-neon bg-neon/10 rounded-lg transition border border-neon/20">
                <i class="fas fa-chart-line w-6"></i>
                <span class="font-medium">Dashboard</span>
            </a>
            <!-- Kelola Kursus -->
            <a href="admin_kursus.php" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition">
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
            <h1 class="text-2xl font-bold text-white">📊 Dashboard Analytics</h1>
            <div class="flex items-center gap-4">
                <span class="text-sm">Halo, <span class="text-neon font-semibold">Administrator</span></span>
            </div>
        </header>

        <!-- Content Area -->
        <div class="p-8 space-y-8">
            
            <!-- Stat Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Total Kursus -->
                <div class="stat-card rounded-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm">Total Kursus</p>
                            <h3 class="text-3xl font-bold text-white mt-2"><?= $total_kursus; ?></h3>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center text-xl">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Pendaftar -->
                <div class="stat-card rounded-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm">Total Pendaftar</p>
                            <h3 class="text-3xl font-bold text-white mt-2"><?= $total_pendaftar; ?></h3>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-purple-500/10 text-purple-400 flex items-center justify-center text-xl">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>

                <!-- Lunas -->
                <div class="stat-card rounded-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm">Pembayaran Lunas</p>
                            <h3 class="text-3xl font-bold text-neon mt-2"><?= $total_lunas; ?></h3>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-neon/10 text-neon flex items-center justify-center text-xl">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <!-- Pending -->
                <div class="stat-card rounded-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm">Pembayaran Pending</p>
                            <h3 class="text-3xl font-bold text-yellow-500 mt-2"><?= $total_pending; ?></h3>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-yellow-500/10 text-yellow-400 flex items-center justify-center text-xl">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Pie Chart -->
                <div class="glass-panel rounded-xl p-6">
                    <h2 class="text-lg font-bold text-white mb-6">Status Pembayaran</h2>
                    <div class="pie-chart-wrapper">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>

                <!-- Bar Chart -->
                <div class="glass-panel rounded-xl p-6">
                    <h2 class="text-lg font-bold text-white mb-6">Pendaftar per Kursus</h2>
                    <canvas id="barChart"></canvas>
                </div>
            </div>

            <!-- Instructor & Info Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Instructor Card -->
                <div class="lg:col-span-2 glass-panel rounded-xl p-8">
                    <h2 class="text-lg font-bold text-white mb-6">👨‍🏫 Informasi Tenaga Pengajar</h2>
                    
                    <div class="flex flex-col sm:flex-row gap-8">
                        <!-- Foto Pengajar -->
                        <div class="flex-shrink-0">
                            <div class="w-40 h-40 rounded-lg overflow-hidden border-2 border-neon/30">
                                <img src="zmzakiy.png" 
                                     alt="Foto Pengajar" class="w-full h-full object-cover">
                            </div>
                        </div>

                        <!-- Bio Pengajar -->
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-white mb-2">Zainuddin Muhammad Zakiy</h3>
                            <div class="space-y-3 mb-6">
                                <div class="flex items-center gap-3">
                                    <span class="text-slate-400">NIM:</span>
                                    <span class="text-white font-semibold">23552011173</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-slate-400">Posisi:</span>
                                    <span class="text-neon font-semibold">Instruktur Kursus Komputer</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-slate-400">Institusi:</span>
                                    <span class="text-white font-semibold">SMK Pena Nugraha Indonesia</span>
                                </div>
                            </div>
                            
                            <p class="text-slate-400 mb-6 leading-relaxed">
                                Seorang instruktur berpengalaman dalam mengajar berbagai kursus komputer dan teknologi. Memiliki dedikasi tinggi dalam membimbing siswa mencapai kompetensi yang diharapkan.
                            </p>

                            <div class="flex gap-3">
                                <div class="flex items-center gap-2 px-3 py-2 bg-slate-800/50 rounded-lg">
                                    <i class="fas fa-award text-neon"></i>
                                    <span class="text-sm text-slate-300">Sertifikat Instruktur</span>
                                </div>
                                <div class="flex items-center gap-2 px-3 py-2 bg-slate-800/50 rounded-lg">
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <span class="text-sm text-slate-300">Rating: 4.8/5</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="glass-panel rounded-xl p-6">
                    <h2 class="text-lg font-bold text-white mb-6">📈 Quick Stats</h2>
                    
                    <div class="space-y-4">
                        <div class="p-4 bg-slate-800/50 rounded-lg">
                            <p class="text-slate-400 text-sm">Pengalaman</p>
                            <p class="text-2xl font-bold text-neon">5+ Tahun</p>
                        </div>

                        <div class="p-4 bg-slate-800/50 rounded-lg">
                            <p class="text-slate-400 text-sm">Total Siswa</p>
                            <p class="text-2xl font-bold text-purple-400"><?= $total_pendaftar; ?> Siswa</p>
                        </div>

                        <div class="p-4 bg-slate-800/50 rounded-lg">
                            <p class="text-slate-400 text-sm">Kursus Aktif</p>
                            <p class="text-2xl font-bold text-blue-400"><?= $total_kursus; ?> Kursus</p>
                        </div>

                        <div class="p-4 bg-slate-800/50 rounded-lg">
                            <p class="text-slate-400 text-sm">Kontak</p>
                            <p class="text-sm text-neon font-semibold">zmzakiy@gmail.com</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Chart.js Scripts -->
    <script>
        // Pie Chart
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        const pieChart = new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($pie_data['labels']); ?>,
                datasets: [{
                    data: <?= json_encode($pie_data['data']); ?>,
                    backgroundColor: <?= json_encode($pie_data['colors']); ?>,
                    borderColor: '#0f172a',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                layout: {
                    padding: 0
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#cbd5e1',
                            font: { size: 13, weight: 'bold' },
                            padding: 20
                        }
                    }
                }
            }
        });

        // Re-render on window resize untuk memastikan responsive sempurna
        window.addEventListener('resize', function() {
            if (pieChart) {
                pieChart.resize();
            }
        });

        // Bar Chart
        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($bar_labels); ?>,
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: <?= json_encode($bar_data); ?>,
                    backgroundColor: '#10b981',
                    borderColor: '#059669',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        labels: {
                            color: '#cbd5e1',
                            font: { size: 12, weight: 'bold' }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#cbd5e1' },
                        grid: { color: '#334155' }
                    },
                    y: {
                        ticks: { color: '#cbd5e1' },
                        grid: { color: '#334155' }
                    }
                }
            }
        });
    </script>

</body>
</html>
