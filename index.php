<?php
// 1. Panggil koneksi ke database
require_once 'koneksi.php';

// 2. Ambil data kursus dari database
$query = "SELECT * FROM courses ORDER BY id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OmJekCourse | Kursus Komputer & Jaringan</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Font Awesome CDN for Social Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Konfigurasi Custom Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        darkbg: '#0f172a',
                        neon: '#10b981', // Emerald green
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
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .glass-card {
            background: linear-gradient(145deg, rgba(30,41,59,0.9) 0%, rgba(15,23,42,0.9) 100%);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: transform 0.3s ease, border-color 0.3s ease;
        }
        .glass-card:hover {
            transform: translateY(-5px);
            border-color: rgba(16, 185, 129, 0.5);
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
        body.light-mode .glass-card {
            background: linear-gradient(145deg, rgba(241,245,249,0.95) 0%, rgba(226,232,240,0.95) 100%);
            border: 1px solid rgba(100, 116, 139, 0.1);
        }
        body.light-mode .glass-card:hover {
            border-color: rgba(16, 185, 129, 0.3);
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
        body.light-mode .bg-slate-900\/50 {
            @apply bg-slate-200;
        }
        body.light-mode .border-slate-800 {
            @apply border-slate-300;
        }
        body.light-mode .border-slate-700\/50 {
            @apply border-slate-300;
        }
        body.light-mode .from-slate-700 {
            @apply from-slate-300;
        }
        body.light-mode .to-slate-900 {
            @apply to-slate-200;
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
<body class="bg-darkbg text-slate-300 font-sans antialiased min-h-screen flex flex-col">

        <!-- Navbar -->
        <nav class="fixed w-full z-50 glass-panel border-b border-slate-700/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <span class="text-neon font-bold text-2xl">&lt;/&gt;</span>
                        <span class="font-bold text-xl text-white tracking-wider">OmJekCourse</span>
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-8">
                            <a href="index.php" class="text-white hover:text-neon px-3 py-2 rounded-md text-sm font-medium transition">Beranda</a>
                            <a href="#kursus" class="text-slate-300 hover:text-neon px-3 py-2 rounded-md text-sm font-medium transition">Daftar Kursus</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

    <!-- Hero Section -->
    <header class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden flex-grow">
        <!-- Background Gradient & Blur -->
        <div class="absolute top-0 left-1/2 w-full -translate-x-1/2 h-full overflow-hidden -z-10">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-neon/20 blur-[120px]"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-blue-500/20 blur-[120px]"></div>
        </div>

        <!-- Background Gallery Transparan -->
        <div class="absolute inset-0 overflow-hidden -z-5 opacity-20">
            <div class="absolute top-0 left-0 w-1/3 h-1/2">
                <img src="https://www.learning.com/wp-content/uploads/2021/10/iStock-860901052-1080x675.jpg" alt="bg-1" class="w-full h-full object-cover blur-sm">
            </div>
            <div class="absolute top-1/3 right-0 w-1/3 h-1/2">
                <img src="https://els.pppkpetra.sch.id/images/gallery/smp_kristen_petra_1/desain_grafis_2018_2019/WEBP1DESAINGRAFIS.jpg" alt="bg-2" class="w-full h-full object-cover blur-sm">
            </div>
            <div class="absolute bottom-0 left-1/4 w-1/3 h-1/2">
                <img src="https://awsimages.detik.net.id/community/media/visual/2023/12/03/canggih-siswa-sd-di-sumba-timur-belajar-gunakan-laptop-terkoneksi-internet-11_169.jpeg?w=650" alt="bg-3" class="w-full h-full object-cover blur-sm">
            </div>
            <div class="absolute top-1/2 right-1/4 w-1/3 h-1/2">
                <img src="https://tkjsmkn4kotaserang.com/wp-content/uploads/2022/05/P_20210919_131949-scaled.jpg" alt="bg-4" class="w-full h-full object-cover blur-sm">
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10" data-aos="fade-up" data-aos-duration="1000">
            <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl mb-6">
                Tingkatkan Skill <span class="text-neon">Teknologi Anda</span>
            </h1>
            <p class="mt-3 max-w-2xl mx-auto text-base text-slate-400 sm:text-lg md:text-xl mb-10">
                Platform belajar komputer interaktif. Mulai dari Komputer Dasar, Desain, hingga Koding. Siap kerja, siap bersaing.
            </p>
            <div class="flex justify-center gap-4">
                <a href="#kursus" class="bg-neon text-darkbg font-bold px-8 py-3 rounded-lg hover:bg-emerald-400 transition transform hover:scale-105">
                    Lihat Kursus
                </a>
            </div>
        </div>
    </header>

        <!-- Gallery Section -->
    <section class="py-20 relative z-10 bg-slate-900/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-white tracking-wide">Galeri Kursus</h2>
                <div class="w-20 h-1 bg-neon mx-auto mt-4 rounded-full"></div>
                <p class="text-slate-400 mt-4">Lihat pengalaman belajar dan suasana kelas kami</p>
            </div>

            <!-- Gallery Grid - 4 Kolom -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Gallery Item 1 -->
                <div class="glass-card rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="0">
                    <div class="relative h-64 overflow-hidden bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center">
                        <img src="https://www.learning.com/wp-content/uploads/2021/10/iStock-860901052-1080x675.jpg" alt="Gallery 1" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-all duration-300"></div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-white font-bold text-lg">Kelas Koding</h3>
                        <p class="text-slate-400 text-sm mt-1">Belajar programming interaktif</p>
                    </div>
                </div>

                <!-- Gallery Item 2 -->
                <div class="glass-card rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="100">
                    <div class="relative h-64 overflow-hidden bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center">
                        <img src="https://els.pppkpetra.sch.id/images/gallery/smp_kristen_petra_1/desain_grafis_2018_2019/WEBP1DESAINGRAFIS.jpg" alt="Gallery 2" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-all duration-300"></div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-white font-bold text-lg">Desain Grafis</h3>
                        <p class="text-slate-400 text-sm mt-1">Kreativitas dengan tools profesional</p>
                    </div>
                </div>

                <!-- Gallery Item 3 -->
                <div class="glass-card rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="200">
                    <div class="relative h-64 overflow-hidden bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center">
                        <img src="https://awsimages.detik.net.id/community/media/visual/2023/12/03/canggih-siswa-sd-di-sumba-timur-belajar-gunakan-laptop-terkoneksi-internet-11_169.jpeg?w=650" alt="Gallery 3" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-all duration-300"></div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-white font-bold text-lg">Microsoft Office</h3>
                        <p class="text-slate-400 text-sm mt-1">Mahir menggunakan Office suites</p>
                    </div>
                </div>

                <!-- Gallery Item 4 -->
                <div class="glass-card rounded-2xl overflow-hidden group" data-aos="fade-up" data-aos-delay="300">
                    <div class="relative h-64 overflow-hidden bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center">
                        <img src="https://tkjsmkn4kotaserang.com/wp-content/uploads/2022/05/P_20210919_131949-scaled.jpg" alt="Gallery 4" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-all duration-300"></div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-white font-bold text-lg">Jaringan Komputer</h3>
                        <p class="text-slate-400 text-sm mt-1">Kuasai administrasi jaringan</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Bento Grid Section untuk Kursus -->
    <section id="kursus" class="py-20 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-white tracking-wide">Program Unggulan</h2>
                <div class="w-20 h-1 bg-neon mx-auto mt-4 rounded-full"></div>
            </div>

            <!-- Bento Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[250px]">
                
                <?php
                if ($result->num_rows > 0) {
                    $i = 0; // Penghitung untuk mengatur lebar grid
                    
                    while($row = $result->fetch_assoc()) {
                        // Logika untuk class grid (0 dan 3 jadi lebar, 1 dan 2 normal)
                        $grid_class = ($i % 4 == 0 || $i % 4 == 3) ? 'md:col-span-2' : '';
                        
                        // Logika untuk warna badge berdasarkan kategori
                        $kategori = $row['kategori'];
                        if ($kategori == 'Koding') {
                            $badge_color = 'bg-blue-500/20 text-blue-400 border-blue-500/30';
                        } elseif ($kategori == 'Desain berbasis Canva') {
                            $badge_color = 'bg-purple-500/20 text-purple-400 border-purple-500/30';
                        } elseif ($kategori == 'Komputer Dasar') {
                            $badge_color = 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30';
                        } else {
                            // Default (Microsoft Office)
                            $badge_color = 'bg-neon/20 text-neon border-neon/30';
                        }

                        // Delay animasi supaya munculnya bergantian
                        $delay = ($i % 4) * 100;
                ?>
                
                <!-- Card Kursus Dinamis -->
                <div class="glass-card rounded-2xl p-6 flex flex-col justify-between relative overflow-hidden <?= $grid_class; ?>" data-aos="fade-up" data-aos-delay="<?= $delay; ?>">
                    <div class="absolute top-4 right-4 <?= $badge_color; ?> px-3 py-1 rounded-full text-xs font-bold border">
                        <?= htmlspecialchars($row['kategori']); ?>
                    </div>
                    
                    <div>
                        <h3 class="text-xl md:text-2xl font-bold text-white mb-2 pt-6 relative z-10">
                            <?= htmlspecialchars($row['judul_kursus']); ?>
                        </h3>
                        <p class="text-slate-400 text-sm mb-4 relative z-10 <?= ($grid_class == 'md:col-span-2') ? 'w-3/4' : ''; ?>">
                            <?= htmlspecialchars(substr($row['deskripsi'], 0, 100)) . '...'; ?>
                        </p>
                    </div>

                    <div class="<?= ($grid_class == 'md:col-span-2') ? 'mt-auto flex items-center justify-between relative z-10' : 'relative z-10'; ?>">
                        <span class="text-lg md:text-xl font-bold text-white block mb-2">
                            Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                        </span>
                        <?php if($grid_class == 'md:col-span-2'): ?>
                            <a href="daftar.php?id=<?= $row['id']; ?>" class="bg-neon/10 text-neon border border-neon/50 px-4 py-2 rounded-lg text-sm font-medium hover:bg-neon hover:text-darkbg transition flex-shrink-0">Daftar Sekarang</a>
                        <?php else: ?>
                            <a href="daftar.php?id=<?= $row['id']; ?>" class="text-neon text-sm font-medium hover:underline block">Daftar Sekarang &rarr;</a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php 
                        $i++; 
                    } // Akhir while loop
                } else {
                    echo "<div class='col-span-full text-center text-slate-500 py-10'>Belum ada kursus yang tersedia saat ini.</div>";
                }
                ?>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-800 bg-slate-900/50 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Main Footer Content -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <!-- About Section -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-neon font-bold text-xl">&lt;/&gt;</span>
                        <span class="font-bold text-white">OmJekCourse</span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Platform belajar komputer terpadu dengan kursus-kursus berkualitas. Kami menyediakan program pembelajaran dari dasar hingga profesional.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-semibold mb-4">Menu Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="index.php" class="text-slate-400 hover:text-neon transition">Beranda</a></li>
                        <li><a href="#kursus" class="text-slate-400 hover:text-neon transition">Daftar Kursus</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-neon transition">Kontak Kami</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-neon transition">FAQ</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div>
                    <h3 class="text-white font-semibold mb-4">Ikuti Kami</h3>
                    <div class="flex gap-4">
                        <a href="https://www.instagram.com/zm_zakiy/" target="_blank" class="w-10 h-10 rounded-full bg-neon/10 text-neon hover:bg-neon hover:text-darkbg transition flex items-center justify-center" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://web.facebook.com/kiki.zm.5" target="_blank" class="w-10 h-10 rounded-full bg-blue-500/10 text-blue-400 hover:bg-blue-500 hover:text-white transition flex items-center justify-center" title="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://www.youtube.com/@zainuddinmz7533" target="_blank" class="w-10 h-10 rounded-full bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition flex items-center justify-center" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank" class="w-10 h-10 rounded-full bg-green-500/10 text-green-400 hover:bg-green-500 hover:text-white transition flex items-center justify-center" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-slate-700/50 pt-6 flex flex-col md:flex-row items-center justify-between">
                <p class="text-slate-500 text-sm">© 2026 OmJekCourse. Dibuat untuk Proyek UAS Web 2.</p>
                <p class="text-slate-500 text-sm mt-4 md:mt-0">Hubungi: <span class="text-neon">+62 812-3456-7890</span></p>
            </div>
        </div>
    </footer>

    <!-- Script AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 50 });
    </script>
</body>
</html>