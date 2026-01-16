# Troubleshooting Guide

## Error: "Database connection error. Please contact administrator."

### Penyebab Umum:

1. **Database belum dibuat**
   - Buka phpMyAdmin: http://localhost/phpmyadmin
   - Buat database baru dengan nama `finance_app`
   - Import file `database/schema.sql`

2. **MySQL service tidak berjalan**
   - Buka XAMPP Control Panel
   - Pastikan MySQL service sudah START (hijau)
   - Jika belum, klik START pada MySQL

3. **File database_local.php tidak ada atau salah**
   - Pastikan file `config/database_local.php` ada
   - Isi file harus sesuai dengan XAMPP:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'finance_app');
     ```

4. **Kredensial database salah**
   - Jika password MySQL Anda bukan kosong, update di `config/database_local.php`
   - Jika username bukan 'root', update juga

### Langkah Perbaikan:

#### Step 1: Pastikan MySQL Berjalan
1. Buka XAMPP Control Panel
2. Pastikan MySQL status: **Running** (hijau)
3. Jika tidak, klik **Start** pada MySQL

#### Step 2: Buat Database
1. Buka browser, akses: http://localhost/phpmyadmin
2. Klik tab **"Databases"**
3. Buat database baru:
   - Database name: `finance_app`
   - Collation: `utf8mb4_unicode_ci`
   - Klik **"Create"**

#### Step 3: Import Database Schema
1. Di phpMyAdmin, pilih database `finance_app`
2. Klik tab **"Import"**
3. Klik **"Choose File"** dan pilih file `database/schema.sql`
4. Klik **"Go"** di bagian bawah
5. Tunggu sampai selesai (harus ada pesan sukses)

#### Step 4: Periksa File Konfigurasi
1. Pastikan file `config/database_local.php` ada
2. Buka file tersebut, pastikan isinya:
   ```php
   <?php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'finance_app');
   ?>
   ```
3. Jika password MySQL Anda tidak kosong, isi di `DB_PASS`

#### Step 5: Test Koneksi
1. Refresh halaman login
2. Jika masih error, cek error log di `logs/error.log`
3. Buka file tersebut untuk melihat detail error

### Error Lainnya:

#### Error: "Table doesn't exist"
- **Solusi**: Import database schema lagi
- Pastikan semua tabel dibuat: `roles`, `users`, `categories`, `transactions`

#### Error: "Access denied for user"
- **Solusi**: Periksa username dan password di `config/database_local.php`
- Pastikan user MySQL memiliki akses ke database

#### Error: "Unknown database"
- **Solusi**: Database belum dibuat atau nama database salah
- Buat database `finance_app` di phpMyAdmin

### Checklist Cepat:

- [ ] MySQL service berjalan di XAMPP
- [ ] Database `finance_app` sudah dibuat
- [ ] File `database/schema.sql` sudah diimport
- [ ] File `config/database_local.php` ada dan benar
- [ ] Kredensial database sesuai dengan XAMPP

### Jika Masih Error:

1. Buka file `logs/error.log` untuk melihat detail error
2. Periksa apakah semua file sudah lengkap
3. Pastikan XAMPP versi terbaru
4. Coba restart MySQL service di XAMPP
5. Pastikan port MySQL (3306) tidak digunakan aplikasi lain

### Untuk Production (InfinityFree):

Jika deploy ke InfinityFree dan masih error:
1. Pastikan kredensial di `config/database.php` sudah benar
2. Pastikan database sudah dibuat di InfinityFree
3. Pastikan file `database_local.php` **TIDAK** diupload (hanya untuk local)
4. Import database melalui phpMyAdmin di InfinityFree

