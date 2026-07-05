<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: login_admin.php");
    exit();
}

require_once 'koneksi.php';

// Ambil data yang sudah lunas
$query = "SELECT enrollments.id AS id_daftar, users.nama_lengkap, users.email, 
                 courses.judul_kursus, courses.harga, enrollments.tanggal_daftar, enrollments.status_pembayaran 
          FROM enrollments 
          JOIN users ON enrollments.user_id = users.id 
          JOIN courses ON enrollments.course_id = courses.id 
          WHERE enrollments.status_pembayaran = 'lunas'
          ORDER BY enrollments.tanggal_daftar DESC";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan PDF - Data Pendaftar Lunas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #10b981;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #0f172a;
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            font-size: 14px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            font-size: 12px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        thead {
            background: #10b981;
            color: white;
        }
        
        th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #10b981;
        }
        
        td {
            padding: 10px 12px;
            border: 1px solid #ddd;
            font-size: 12px;
        }
        
        tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        tbody tr:hover {
            background: #f0f0f0;
        }
        
        .status-lunas {
            background: #d1fae5;
            color: #065f46;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 11px;
        }
        
        .total-section {
            margin-top: 20px;
            text-align: right;
            padding: 15px;
            background: #f0fdf4;
            border: 2px solid #10b981;
            border-radius: 5px;
        }
        
        .total-section h3 {
            color: #0f172a;
            margin-bottom: 8px;
        }
        
        .total-amount {
            font-size: 18px;
            color: #10b981;
            font-weight: 700;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        
        .button-container {
            margin: 20px 0;
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-print {
            background: #10b981;
            color: white;
        }
        
        .btn-print:hover {
            background: #059669;
        }
        
        .btn-back {
            background: #6b7280;
            color: white;
        }
        
        .btn-back:hover {
            background: #4b5563;
        }
        
        @media print {
            .button-container {
                display: none;
            }
            body {
                background: white;
            }
            .container {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📊 LAPORAN DATA PENDAFTAR LUNAS</h1>
            <p>OmJekCourse - Platform Belajar Komputer</p>
            <div class="info-row">
                <span>Tanggal Cetak: <?= date('d-m-Y H:i:s'); ?></span>
                <span>Total Pendaftar Lunas: <strong><?= $result->num_rows; ?></strong></span>
            </div>
        </div>

        <!-- Button -->
        <div class="button-container">
            <button class="btn btn-print" onclick="window.print()">
                <i>🖨️</i> Cetak / Simpan PDF
            </button>
            <button class="btn btn-back" onclick="window.history.back()">
                ← Kembali
            </button>
        </div>

        <!-- Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 15%;">Tgl Daftar</th>
                    <th style="width: 20%;">Nama Siswa</th>
                    <th style="width: 25%;">Kursus</th>
                    <th style="width: 15%;">Harga</th>
                    <th style="width: 20%;">Email</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $total_harga = 0;
                if ($result->num_rows > 0) { 
                    while($row = $result->fetch_assoc()) {
                        $total_harga += $row['harga'];
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tanggal_daftar'])); ?></td>
                    <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td><?= htmlspecialchars($row['judul_kursus']); ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                </tr>
                <?php 
                    } 
                } else {
                ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">Belum ada data pendaftar yang lunas</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Total Section -->
        <?php if ($result->num_rows > 0) { ?>
        <div class="total-section">
            <h3>💰 TOTAL PENDAPATAN</h3>
            <div class="total-amount">Rp <?= number_format($total_harga, 0, ',', '.'); ?></div>
        </div>
        <?php } ?>

        <!-- Footer -->
        <div class="footer">
            <p>Laporan ini dicetak otomatis oleh sistem OmJekCourse pada <?= date('d F Y H:i'); ?></p>
            <p>Untuk informasi lebih lanjut, hubungi admin@OmJekcourse.id</p>
        </div>
    </div>

    <script>
        // Auto-focus ke print dialog saat page load
        window.addEventListener('load', function() {
            // Bisa dipilih manual atau auto-print
            // window.print();
        });
    </script>
</body>
</html>
