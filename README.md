# Aplikasi Keuangan Pribadi

Aplikasi keuangan pribadi yang dibangun menggunakan PHP Native, MySQL, dan Bootstrap 5. Aplikasi ini fokus pada integritas data dan visualisasi keuangan dengan sistem multi-role untuk memisahkan hak akses.

## Fitur Utama

### 1. Pencatatan Transaksi
- Mencatat pemasukan dan pengeluaran dengan detail tanggal, kategori, dan deskripsi
- Manajemen transaksi yang mudah dengan CRUD lengkap

### 2. Manajemen Anggaran (Budgeting)
- Menetapkan batas pengeluaran untuk kategori tertentu
- Monitoring anggaran dengan progress bar dan peringatan
- Visualisasi penggunaan anggaran per kategori

### 3. Visualisasi Data
- Dashboard interaktif dengan grafik tren keuangan 6 bulan terakhir
- Statistik real-time untuk pemasukan, pengeluaran, dan saldo
- Monitoring anggaran dengan indikator visual

### 4. Multi-Role System
- **Admin**: Akses penuh untuk pengelolaan sistem
- **User**: Manajemen keuangan pribadi
- **Auditor**: Akses view-only untuk pemeriksaan

## Teknologi

- **Backend**: PHP Native
- **Database**: MySQL
- **Frontend**: Bootstrap 5, Chart.js
- **Icons**: Bootstrap Icons

## Instalasi

### Untuk Local Development (XAMPP)

#### 1. Persyaratan
- XAMPP (PHP 7.4+ dan MySQL)
- Web Browser modern

#### 2. Setup Database

1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Import file `database/schema.sql`

#### 3. Konfigurasi Local

1. Copy `config/database_local.php.example` ke `config/database_local.php`
2. Edit `config/database_local.php` dengan kredensial local Anda:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'finance_app');
```

#### 4. Akses Aplikasi

1. Letakkan folder projek di `C:\xampp\htdocs\projek-uas`
2. Akses melalui browser: `http://localhost/projek-uas/login.php`

### Untuk Production Hosting (InfinityFree)

**Lihat file `INSTALL.md` untuk panduan lengkap instalasi di InfinityFree.**

Ringkasan:
1. Upload semua file ke hosting
2. Edit `config/database.php` dengan kredensial database dari InfinityFree
3. Import database melalui phpMyAdmin
4. Set permissions folder `logs` ke 755
5. Akses aplikasi melalui domain Anda

### Login Default

- **Email**: admin@finance.com
- **Password**: admin123

**⚠️ PENTING: Segera ubah password setelah login pertama!**

## Struktur Folder

```
projek-uas/
├── config/
│   ├── config.php          # Konfigurasi aplikasi
│   └── database.php        # Koneksi database
├── database/
│   └── schema.sql          # Skema database
├── includes/
│   ├── header.php          # Header template
│   └── footer.php          # Footer template
├── dashboard.php           # Dashboard utama
├── login.php              # Halaman login
├── logout.php             # Logout handler
├── users.php              # Manajemen pengguna (Admin)
├── categories.php         # Manajemen kategori (Admin)
├── transactions.php       # Manajemen transaksi (Admin)
├── my_categories.php      # Kategori pribadi (User)
├── my_transactions.php    # Transaksi pribadi (User)
├── budget.php             # Manajemen anggaran (User)
├── all_transactions.php   # Semua transaksi (Auditor)
└── README.md             # Dokumentasi
```

## Hak Akses per Role

### Admin
- ✅ Dashboard dengan statistik global
- ✅ Manajemen Pengguna (CRUD)
- ✅ Manajemen Kategori Sistem
- ✅ Manajemen Transaksi (semua pengguna)

### User
- ✅ Dashboard personal dengan grafik tren
- ✅ Manajemen Kategori Pribadi
- ✅ Manajemen Transaksi Pribadi
- ✅ Manajemen Anggaran per Kategori
- ✅ Monitoring anggaran dengan progress bar

### Auditor
- ✅ Dashboard dengan statistik global
- ✅ View semua transaksi (read-only)
- ❌ Tidak dapat menambah, mengedit, atau menghapus

## Fitur Keamanan

- Password hashing menggunakan `password_hash()`
- Session management untuk autentikasi
- Role-based access control (RBAC)
- Data isolation untuk User (hanya melihat data sendiri)
- SQL injection protection dengan prepared statements

## Screenshot Fitur

### Dashboard User
- Grafik tren pemasukan vs pengeluaran 6 bulan terakhir
- Statistik bulanan (pemasukan, pengeluaran, saldo)
- Monitoring anggaran dengan progress bar dan peringatan

### Manajemen Anggaran
- Ringkasan total anggaran, pengeluaran, dan sisa
- Detail anggaran per kategori dengan progress bar
- Edit anggaran per kategori

### Manajemen Transaksi
- Daftar transaksi dengan filter dan sorting
- Form tambah/edit transaksi
- Konfirmasi sebelum menghapus

## Catatan Penting

1. **Password Default**: Pastikan untuk mengubah password default setelah login pertama kali
2. **Backup Database**: Lakukan backup database secara berkala
3. **Keamanan**: Untuk production, nonaktifkan `display_errors` di `config/config.php`
4. **Performance**: Database sudah dioptimasi dengan index pada kolom yang sering digunakan

## Lisensi

Aplikasi ini dibuat untuk keperluan UAS (Ujian Akhir Semester).

## Kontributor

Dibuat dengan ❤️ menggunakan PHP Native, MySQL, dan Bootstrap 5.

