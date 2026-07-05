<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: login_admin.php");
    exit();
}

require_once 'koneksi.php';

$pesan_error = "";
$pesan_sukses = "";

// Ambil data berdasarkan ID
if (isset($_GET['id'])) {
    $id = $conn->real_escape_string($_GET['id']);
    
    // Query untuk ambil data enrollment
    $query = "SELECT enrollments.id, enrollments.status_pembayaran, users.nama_lengkap, courses.judul_kursus
              FROM enrollments
              JOIN users ON enrollments.user_id = users.id
              JOIN courses ON enrollments.course_id = courses.id
              WHERE enrollments.id = '$id'";
    
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        header("Location: admin_pendaftar.php?error=Data tidak ditemukan");
        exit();
    }
} else {
    header("Location: admin_pendaftar.php?error=ID tidak diberikan");
    exit();
}

// Cek apakah form di-submit
if (isset($_POST['update'])) {
    $status_baru = $conn->real_escape_string($_POST['status']);
    
    $update_query = "UPDATE enrollments SET status_pembayaran = '$status_baru' WHERE id = '$id'";
    
    if ($conn->query($update_query) === TRUE) {
        header("Location: admin_pendaftar.php?success=Status berhasil diubah");
        exit();
    } else {
        $pesan_error = "Gagal update status: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status Pendaftar</title>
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

    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8 justify-between">
            <div class="flex items-center gap-4">
                <a href="admin_pendaftar.php" class="w-10 h-10 glass-panel rounded-full flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-700 transition">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-2xl font-bold text-white">Update Status Pendaftar</h1>
            </div>
        </div>

        <!-- Pesan Error -->
        <?php if($pesan_error != ""): ?>
            <div class="bg-red-500/20 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-6">
                <?= $pesan_error; ?>
            </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="glass-panel rounded-xl p-6 md:p-8">
            <!-- Info Data -->
            <div class="mb-8 p-4 bg-slate-800/50 rounded-lg border border-slate-700">
                <div class="mb-4">
                    <p class="text-slate-400 text-sm">Nama Siswa</p>
                    <p class="text-white font-bold text-lg"><?= htmlspecialchars($row['nama_lengkap']); ?></p>
                </div>
                <div>
                    <p class="text-slate-400 text-sm">Kursus yang Diambil</p>
                    <p class="text-white font-bold text-lg"><?= htmlspecialchars($row['judul_kursus']); ?></p>
                </div>
            </div>

            <!-- Form Update Status -->
            <form action="" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-3">Status Pembayaran</label>
                    <div class="flex gap-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="status" value="pending" <?= $row['status_pembayaran'] == 'pending' ? 'checked' : ''; ?> class="w-4 h-4 cursor-pointer">
                            <span class="ml-3">
                                <span class="text-sm font-medium text-white">Pending</span>
                                <p class="text-xs text-slate-400">Menunggu pembayaran</p>
                            </span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="status" value="lunas" <?= $row['status_pembayaran'] == 'lunas' ? 'checked' : ''; ?> class="w-4 h-4 cursor-pointer">
                            <span class="ml-3">
                                <span class="text-sm font-medium text-white">Lunas</span>
                                <p class="text-xs text-slate-400">Pembayaran selesai</p>
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="flex justify-end gap-4 pt-4 border-t border-slate-700/50">
                    <a href="admin_pendaftar.php" class="px-6 py-2.5 rounded-lg font-medium text-slate-300 hover:text-white hover:bg-slate-700 transition">Batal</a>
                    <button type="submit" name="update" class="bg-neon text-darkbg px-8 py-2.5 rounded-lg font-bold hover:bg-emerald-400 transition shadow-[0_0_15px_rgba(16,185,129,0.3)]">
                        <i class="fas fa-check mr-2"></i> Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>