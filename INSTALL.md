# Panduan Instalasi untuk InfinityFree Hosting

## Persiapan

1. **Daftar di InfinityFree**
   - Kunjungi https://www.infinityfree.net
   - Buat akun gratis
   - Buat website baru

2. **Database Setup di InfinityFree**
   - Login ke InfinityFree Control Panel
   - Buka "MySQL Databases"
   - Buat database baru
   - Catat: Database Name, Username, Password, Host (biasanya `sqlXXX.infinityfree.com`)

## Langkah Instalasi

### 1. Upload File ke InfinityFree

**Menggunakan File Manager di InfinityFree:**
- Login ke InfinityFree Control Panel
- Buka "File Manager"
- Upload semua file aplikasi ke folder `htdocs` atau root directory

**Menggunakan FTP:**
- Gunakan FTP client (FileZilla, WinSCP, dll)
- Host: `ftpupload.net` (atau sesuai info dari InfinityFree)
- Username & Password: dari InfinityFree Control Panel
- Upload semua file ke folder `htdocs`

### 2. Konfigurasi Database

Edit file `config/database.php`:

```php
define('DB_HOST', 'sqlXXX.infinityfree.com'); // Ganti dengan host dari InfinityFree
define('DB_USER', 'epiz_XXXXXX'); // Ganti dengan username database
define('DB_PASS', 'your_password'); // Ganti dengan password database
define('DB_NAME', 'epiz_XXXXXX_dbname'); // Ganti dengan nama database
```

**PENTING:** Jangan upload file `database_local.php` ke hosting!

### 3. Import Database

**Opsi 1: Menggunakan phpMyAdmin di InfinityFree**
- Login ke InfinityFree Control Panel
- Buka "phpMyAdmin"
- Pilih database Anda
- Klik tab "Import"
- Pilih file `database/schema.sql`
- Klik "Go"

**Opsi 2: Menggunakan SQL Script**
- Buka phpMyAdmin
- Pilih database
- Klik tab "SQL"
- Copy-paste isi file `database/schema.sql`
- Klik "Go"

### 4. Set Permissions

Pastikan folder `logs` dapat ditulis:
- Di File Manager, klik kanan folder `logs`
- Set permissions ke `755` atau `777` (jika perlu)

### 5. Konfigurasi Base URL

File `config/config.php` sudah otomatis mendeteksi Base URL, jadi tidak perlu diubah.

### 6. Uji Aplikasi

1. Buka website Anda di browser
2. Login dengan:
   - Email: `admin@finance.com`
   - Password: `admin123`
3. **PENTING:** Segera ubah password admin setelah login pertama!

## Troubleshooting

### Error: "Database connection failed"
- Periksa kredensial database di `config/database.php`
- Pastikan database sudah dibuat di InfinityFree
- Pastikan host, username, password, dan nama database benar

### Error: "Permission denied" untuk folder logs
- Set permissions folder `logs` ke `755` atau `777`
- Pastikan folder `logs` ada dan dapat ditulis

### Error: "404 Not Found"
- Pastikan semua file sudah diupload ke folder yang benar
- Periksa struktur folder di hosting

### Error: "Session start failed"
- Pastikan folder `tmp` atau `sessions` dapat ditulis
- InfinityFree biasanya sudah mengatur ini otomatis

### Aplikasi lambat
- InfinityFree adalah hosting gratis, jadi performa terbatas
- Pertimbangkan upgrade ke hosting berbayar untuk performa lebih baik

## Keamanan Tambahan

1. **Hapus file contoh:**
   - Hapus `database_local.php.example` jika tidak diperlukan
   - Hapus `README.md` jika tidak ingin ditampilkan

2. **Ubah password default:**
   - Segera ubah password admin setelah instalasi
   - Gunakan password yang kuat (minimal 12 karakter)

3. **Backup database:**
   - Lakukan backup database secara berkala
   - Gunakan fitur backup di InfinityFree Control Panel

4. **Update aplikasi:**
   - Periksa update keamanan secara berkala
   - Backup sebelum update

## Catatan Penting

- InfinityFree memiliki batasan untuk hosting gratis (CPU, memory, dll)
- Untuk aplikasi production yang serius, pertimbangkan hosting berbayar
- Backup database secara rutin
- Jangan share kredensial database ke publik

## Support

Jika mengalami masalah:
1. Periksa error log di folder `logs/error.log`
2. Periksa security log di folder `logs/security.log`
3. Hubungi support InfinityFree jika masalah terkait hosting

