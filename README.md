# 📚 OmJekCourse - Platform Kursus Online

## 📖 Deskripsi Aplikasi

**OmJekCourse** adalah sebuah **Full-Stack Web Application** yang merupakan platform manajemen kursus online. Aplikasi ini memungkinkan pengguna untuk melihat daftar kursus yang tersedia, mendaftar ke kursus pilihan mereka, dan administrator dapat mengelola kursus, data pendaftar, serta status pembayaran.

### Fitur Utama:

**📌 Untuk User (Publik):**
- Landing page dengan tampilan hero section dan galeri kursus
- Melihat daftar lengkap kursus yang tersedia
- Mendaftar ke kursus dengan form pendaftaran
- Tampilan responsif dan user-friendly

**🛠️ Untuk Admin:**
- **Dashboard Analytics** dengan statistik dan chart visualisasi
- **Manajemen Kursus (CRUD)** - Tambah, Lihat, Edit, Hapus kursus
- **Manajemen Pendaftar (CRUD)** - Lihat daftar pendaftar, Update status pembayaran, Hapus data pendaftar
- **Export PDF** - Laporan pendaftar dengan status pembayaran "Lunas"
- **Sistem Autentikasi** - Login admin dengan session management

### Teknologi yang Digunakan:

| Kategori | Teknologi |
|----------|-----------|
| **Backend** | PHP 7.4+ (OOP dengan MySQLi) |
| **Frontend** | HTML5, Tailwind CSS 3.x, JavaScript |
| **Database** | MySQL 5.7+ |
| **Library** | Chart.js, Font Awesome 6.4.0, AOS Animation 2.3.1 |
| **Server** | Apache (XAMPP/WAMP) |

---

## 📸 Screenshot Aplikasi

### 1️⃣ Halaman Login Sang Admin
![Screenshot 1](./SS_PEWEB2_1.PNG)

### 2️⃣ Halaman Dashboard
![Screenshot 2](./SS_PEWEB2_2.PNG)

### 3️⃣ Halaman Managemen Kursus - CRUD
![Screenshot 3](./SS_PEWEB2_3.PNG)

### 4️⃣ Halaman Kelola Tambah Kursus - CRUD
![Screenshot 4](./SS_PEWEB2_4.PNG)

### 5️⃣ Halaman Edit Kursus - CRUD
![Screenshot 5](./SS_PEWEB2_5.PNG)

### 6️⃣ Halaman Data Pendaftar Kursus Pending / Lunas
![Screenshot 6](./SS_PEWEB2_6.PNG)

### 7️⃣ Halaman Update Data Pendaftar Kursus Pending / Lunas
![Screenshot 7](./SS_PEWEB2_7.PNG)

### 8️⃣ Halaman Cetak Laporan via PDF
![Screenshot 8](./SS_PEWEB2_8.PNG)

### 9️⃣ Halaman Index sang Calon Anggota Kursus
![Screenshot 9](./SS_PEWEB2_9.PNG)

### 🔟 Halaman Index
![Screenshot 10](./SS_PEWEB2_10.PNG)

### 1️⃣1️⃣ Halaman Form Pendaftaran Kursus
![Screenshot 11](./SS_PEWEB2_11.PNG)

---

### Struktur Rumpun CRUD:

**Rumpun 1: Manajemen Kursus**
- Tabel: `courses`
- Operasi: CREATE (tambah_kursus.php), READ (admin_kursus.php), UPDATE (edit_kursus.php), DELETE (hapus_kursus.php)

**Rumpun 2: Manajemen Pendaftar & Status Pembayaran**
- Tabel: `enrollments` (relasi dengan `users` dan `courses`)
- Operasi: READ (admin_pendaftar.php), UPDATE (ubah_status.php), DELETE (hapus_pendaftar.php)
- Fitur Tambahan: Export PDF (cetak_pdf_pendaftar.php)

---

## 🚀 Panduan Menjalankan Aplikasi

### Prerequisites (Prasyarat)

Pastikan sudah terinstall:
- **XAMPP** atau **WAMP** (Apache + MySQL + PHP)
- **PHP 7.4+**
- **MySQL 5.7+**
- **Text Editor** (VS Code, Sublime, dll)
- **Browser** (Chrome, Firefox, Edge)

### Step-by-Step Setup Backend & Frontend

#### **1️⃣ Setup Database MySQL**

**1. Buka phpMyAdmin**
- Jalankan XAMPP Control Panel
- Click tombol "Start" pada Apache dan MySQL
- Buka browser → `http://localhost/phpmyadmin`

**2. Buat Database Baru**
- Di phpMyAdmin, click "New" atau "Create database"
- Nama database: `db_kursus_komputer`
- Charset: `utf8mb4_unicode_ci`
- Click "Create"

**3. Import File Database**
```sql
-- Buka direktori project: UAS_PEWEB_2
-- Cari file: database-dump.sql (jika ada)
-- atau buat table secara manual mengikuti struktur di bawah
```

**4. Struktur Tabel Manual** (jika tidak ada file SQL):

```sql
-- Tabel: users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel: courses
CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_kursus VARCHAR(50) UNIQUE NOT NULL,
    judul_kursus VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga INT NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel: enrollments
CREATE TABLE enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    tanggal_daftar DATE DEFAULT CURRENT_DATE,
    status_pembayaran ENUM('pending', 'lunas') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Tabel: admin_login (untuk autentikasi admin)
CREATE TABLE admin_login (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

#### **2️⃣ Setup Project Files**

**1. Copy Folder Project**
```bash
# Copy seluruh folder UAS_PEWEB_2 ke htdocs
# Lokasi: C:/xampp/htdocs/ (Windows)
#         /Applications/XAMPP/htdocs/ (Mac)
#         /opt/lampp/htdocs/ (Linux)
```

**2. Verifikasi Struktur Folder**
```
htdocs/
└── UAS_PEWEB_2/
    ├── index.php                (Landing Page)
    ├── daftar.php               (Form Pendaftaran User)
    ├── tampil_kursus.php        (Detail Kursus)
    ├── login_admin.php          (Login Admin)
    ├── admin_kursus.php         (Manajemen Kursus)
    ├── admin_pendaftar.php      (Manajemen Pendaftar)
    ├── dashboard.php            (Admin Dashboard)
    ├── tambah_kursus.php        (Tambah Kursus)
    ├── edit_kursus.php          (Edit Kursus)
    ├── hapus_kursus.php         (Hapus Kursus)
    ├── ubah_status.php          (Ubah Status Pembayaran)
    ├── hapus_pendaftar.php      (Hapus Pendaftar)
    ├── cetak_pdf_pendaftar.php  (Export PDF)
    ├── koneksi.php              (Database Connection)
    ├── logout.php               (Logout)
    └── README.md                (File ini)
```

---

#### **3️⃣ Setup File Koneksi Database**

**1. Edit File: `koneksi.php`**
```php
<?php
$server = "localhost";      // Host MySQL
$user = "root";             // Username MySQL (default: root)
$password = "";             // Password MySQL (default: kosong)
$database = "db_kursus_komputer";  // Nama database

// Buat koneksi
$conn = new mysqli($server, $user, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");
?>
```

**Sesuaikan nilai:**
- `$server` = localhost (atau IP server jika remote)
- `$user` = username MySQL Anda
- `$password` = password MySQL Anda
- `$database` = `db_kursus_komputer`

---

#### **4️⃣ Setup Admin Account**

**1. Buka phpMyAdmin → tabel `admin_login`**

**2. Insert admin default:**
```sql
INSERT INTO admin_login (username, password, email) 
VALUES ('admin', 'admin123', 'admin@OmJekCourse.id');
```

⚠️ **Catatan:** Password sebaiknya di-hash menggunakan `password_hash()` untuk production:
```php
// Generate hashed password di PHP:
echo password_hash("admin123", PASSWORD_BCRYPT);
```

---

#### **5️⃣ Jalankan Backend di Local**

**1. Buka Terminal / Command Prompt**

**Windows (PowerShell/CMD):**
```powershell
# Navigate ke project folder
cd D:\00 PROJEK VISUAL CODE\UAS_PEWEB_2
```

**Mac/Linux:**
```bash
cd ~/path/to/UAS_PEWEB_2
```

**2. Jalankan Server PHP Built-in**
```bash
# Jalankan server di port 8000
php -S localhost:8000

# atau jalankan di port berbeda
php -S localhost:8080
```

**Output yang muncul:**
```
Development Server started at http://localhost:8000
Press Ctrl-C to quit.
```

---

#### **6️⃣ Akses Frontend di Browser**

**1. Buka Browser (Chrome, Firefox, Edge)**

**2. Akses URL:**
```
http://localhost/UAS_PEWEB_2/

atau (jika pakai built-in server):

http://localhost:8000/
```

---

### 📋 Testing Checklist

#### **User (Publik):**
- [ ] Buka landing page → `http://localhost/UAS_PEWEB_2/`
- [ ] Lihat hero section, gallery, dan daftar kursus
- [ ] Click tombol "Daftar Sekarang" pada kursus
- [ ] Isi form pendaftaran
- [ ] Submit dan verifikasi data tersimpan di database

#### **Admin:**
- [ ] Akses login admin → `http://localhost/UAS_PEWEB_2/login_admin.php`
- [ ] Login dengan:
  - Username: `admin`
  - Password: `admin123`
- [ ] Verifikasi dashboard menampilkan chart dan statistik
- [ ] Test CRUD Kursus (Tambah, Edit, Hapus)
- [ ] Test CRUD Pendaftar (Lihat, Update Status, Hapus)
- [ ] Test Export PDF laporan pendaftar

---

## 🗂️ Penjelasan File Penting

| File | Fungsi |
|------|--------|
| `index.php` | Landing page publik dengan hero, gallery, kursus |
| `koneksi.php` | File koneksi database MySQL |
| `admin_kursus.php` | Panel admin untuk manajemen kursus |
| `admin_pendaftar.php` | Panel admin untuk manajemen pendaftar |
| `dashboard.php` | Dashboard admin dengan analytics & charts |
| `tambah_kursus.php` | Form tambah kursus baru |
| `edit_kursus.php` | Form edit kursus existing |
| `ubah_status.php` | Form ubah status pembayaran pendaftar |
| `cetak_pdf_pendaftar.php` | Export laporan PDF untuk pendaftar lunas |
| `login_admin.php` | Form login administrator |
| `logout.php` | Proses logout session |

---

## 🔐 Fitur Keamanan

✅ **Implementasi Keamanan:**
- Session Management untuk admin
- SQL Injection Prevention dengan `real_escape_string()`
- Password hashing (dapat ditingkatkan dengan bcrypt)
- CSRF token (opsional untuk ditambahkan)

⚠️ **Rekomendasi untuk Production:**
- Gunakan `password_hash()` dan `password_verify()` untuk password
- Implementasi CSRF Token
- Gunakan Prepared Statements
- HTTPS enforcement
- Rate limiting untuk login

---

## 📊 Database Relationships

```
users
  ↓ (1:N)
enrollments
  ↓ (N:1)
courses
```

**Penjelasan:**
- 1 user dapat mengikuti banyak kursus (1:N)
- 1 kursus dapat diikuti oleh banyak user (1:N)
- enrollments adalah tabel junction yang menghubungkan users dan courses

---

## 🎨 Fitur Frontend

✨ **UI/UX Features:**
- Responsive design (Mobile, Tablet, Desktop)
- Dark theme dengan glass morphism effect
- Tailwind CSS untuk styling
- Smooth animations dengan AOS library
- Font Awesome icons
- Chart.js untuk data visualization
- Gradient backgrounds dan shadow effects

---

## 📝 Troubleshooting

### ❌ Error: "Connection failed: Unknown database"
**Solusi:**
- Verifikasi nama database: `db_kursus_komputer`
- Pastikan database sudah dibuat di phpMyAdmin

### ❌ Error: "Access denied for user 'root'@'localhost'"
**Solusi:**
- Check username & password di `koneksi.php`
- Jika MySQL memiliki password, update `koneksi.php`

### ❌ Halaman blank / Error 500
**Solusi:**
- Buka `php.ini` dan enable `display_errors`
- Check Apache error log di XAMPP
- Verifikasi PATH file-file PHP

### ❌ Chart tidak tampil di Dashboard
**Solusi:**
- Pastikan CDN Chart.js terbuka dengan baik
- Check browser console (F12 → Console) untuk error message

### ❌ Admin tidak bisa login
**Solusi:**
- Verifikasi data di tabel `admin_login`
- Check session di `login_admin.php`

---

## 📦 Deployment (Optional)

Untuk deployment ke hosting:
1. Upload files ke server hosting
2. Create database baru di hosting cPanel
3. Update `koneksi.php` dengan credentials hosting
4. Upload database dump
5. Update base URL jika diperlukan

---

## 👨‍💻 Informasi Developer

- **Nama:** Zainuddin Muhammad Zakiy  
- **NIM:** 23552011173  
- **Institusi:** SMK Pena Nugraha Indonesia
- **Email:** zmzakiy@gmail.com

---

## 📄 Lisensi

Proyek ini dibuat untuk keperluan akademik (Tugas UAS PEWEB 2).

---

## ✅ Requirement Checklist

- [x] Database Integration (MySQL)
- [x] CRUD Lengkap Rumpun 1 (Courses)
- [x] CRUD Lengkap Rumpun 2 (Enrollments + Status Update)
- [x] Relasi Antar Tabel (users ↔ courses via enrollments)
- [x] Frontend Menarik (Tailwind CSS, Glass Morphism, Charts)
- [x] GitHub Integration (Repository tersedia)
- [x] README.md Lengkap (File ini)
- [x] Admin Dashboard dengan Analytics
- [x] Export PDF Functionality
- [x] Responsive Design

---

**Last Updated:** July 5, 2026  
**Status:** ✅ Production Ready

