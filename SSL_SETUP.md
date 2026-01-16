# Panduan Mengaktifkan SSL/HTTPS di InfinityFree

## Mengapa Website Ditandai "Dangerous" oleh Chrome?

Chrome menandai website sebagai "Dangerous" karena:
1. **Tidak menggunakan HTTPS** - Website masih menggunakan HTTP (tidak aman)
2. **Tidak ada SSL Certificate** - Data dikirim tanpa enkripsi
3. **Google Safe Browsing** - Website baru atau belum terverifikasi

## Solusi: Aktifkan SSL di InfinityFree

### Langkah 1: Aktifkan SSL di InfinityFree Control Panel

1. **Login ke InfinityFree Control Panel**
   - Kunjungi: https://www.infinityfree.net
   - Login dengan akun Anda

2. **Buka Website Manager**
   - Klik "Website Manager" atau "Manage"
   - Pilih website Anda (dompetkita.infinityfreeapp.com)

3. **Aktifkan SSL**
   - Cari menu "SSL" atau "Security"
   - Klik "Enable SSL" atau "Activate SSL"
   - Pilih "Let's Encrypt" (gratis)
   - Tunggu proses aktivasi (biasanya 5-15 menit)

4. **Verifikasi SSL Aktif**
   - Setelah aktif, Anda akan melihat ikon gembok hijau
   - Status SSL: **Active** atau **Enabled**

### Langkah 2: Update .htaccess (Sudah Diperbaiki)

File `.htaccess` sudah dikonfigurasi untuk:
- ✅ Force redirect HTTP ke HTTPS
- ✅ Security headers untuk HTTPS
- ✅ HSTS (HTTP Strict Transport Security)

**Catatan:** Jika SSL belum aktif, website akan redirect loop. Jadi aktifkan SSL dulu di InfinityFree!

### Langkah 3: Test Website

1. **Akses dengan HTTPS**
   - Buka: `https://dompetkita.infinityfreeapp.com`
   - Pastikan ada ikon gembok hijau di address bar
   - Pastikan tidak ada peringatan "Not Secure"

2. **Test Redirect**
   - Buka: `http://dompetkita.infinityfreeapp.com` (tanpa s)
   - Harus otomatis redirect ke HTTPS

### Langkah 4: Submit ke Google Safe Browsing (Opsional)

Jika masih ditandai "Dangerous" setelah SSL aktif:

1. **Google Search Console**
   - Kunjungi: https://search.google.com/search-console
   - Tambahkan property website Anda
   - Verifikasi ownership
   - Request indexing

2. **Google Safe Browsing Status**
   - Cek di: https://transparencyreport.google.com/safe-browsing/search
   - Masukkan URL website Anda
   - Jika masih terdeteksi, tunggu beberapa hari (biasanya 1-7 hari)

## Troubleshooting

### Masalah: Redirect Loop Setelah Aktifkan SSL

**Solusi:**
- Pastikan SSL benar-benar aktif di InfinityFree
- Tunggu 15-30 menit setelah aktivasi
- Clear cache browser
- Coba akses dengan incognito mode

### Masalah: SSL Certificate Error

**Solusi:**
- Pastikan domain sudah terverifikasi di InfinityFree
- Pastikan DNS sudah benar
- Tunggu beberapa jam untuk propagasi SSL

### Masalah: Masih "Not Secure" Setelah SSL Aktif

**Solusi:**
1. Pastikan semua link menggunakan HTTPS
2. Pastikan tidak ada mixed content (HTTP resources di HTTPS page)
3. Clear browser cache
4. Coba di browser lain

### Masalah: Website Tidak Bisa Diakses Setelah Aktifkan SSL

**Solusi:**
- Nonaktifkan sementara redirect HTTPS di .htaccess
- Atau comment baris ini di .htaccess:
  ```apache
  # RewriteCond %{HTTPS} off
  # RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
  ```
- Aktifkan kembali setelah SSL benar-benar aktif

## Checklist

Setelah mengikuti panduan ini:

- [ ] SSL sudah aktif di InfinityFree Control Panel
- [ ] Website bisa diakses dengan HTTPS
- [ ] Ada ikon gembok hijau di browser
- [ ] HTTP otomatis redirect ke HTTPS
- [ ] Tidak ada peringatan "Not Secure"
- [ ] Tidak ada peringatan "Dangerous" (setelah beberapa hari)

## Catatan Penting

1. **SSL Gratis dari InfinityFree**
   - InfinityFree menyediakan SSL gratis via Let's Encrypt
   - Tidak perlu membayar untuk SSL
   - Auto-renew setiap 90 hari

2. **Waktu Aktivasi**
   - SSL biasanya aktif dalam 5-15 menit
   - Kadang perlu waktu hingga 1 jam
   - Sabar dan tunggu

3. **Google Safe Browsing**
   - Setelah SSL aktif, tunggu 1-7 hari
   - Google akan update status website
   - Website baru biasanya butuh waktu untuk terverifikasi

4. **Browser Cache**
   - Clear cache browser setelah SSL aktif
   - Atau gunakan incognito mode untuk test
   - Chrome kadang cache warning lama

## Alternatif: Gunakan Domain Sendiri

Jika masih bermasalah dengan subdomain InfinityFree:
- Beli domain sendiri (misal: dompetkita.com)
- Point domain ke InfinityFree
- Aktifkan SSL untuk domain tersebut
- Biasanya lebih cepat terverifikasi Google

## Support

Jika masih bermasalah:
1. Cek status SSL di InfinityFree Control Panel
2. Hubungi support InfinityFree
3. Cek error log di `logs/error.log`
4. Pastikan semua file sudah diupload dengan benar


