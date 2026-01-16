# Deployment Checklist untuk InfinityFree

Gunakan checklist ini sebelum dan setelah deploy aplikasi ke InfinityFree.

## Sebelum Deploy

### File Preparation
- [ ] Semua file sudah diupload ke hosting
- [ ] File `config/database.php` sudah dikonfigurasi dengan kredensial InfinityFree
- [ ] File `config/database_local.php` TIDAK diupload (hanya untuk local)
- [ ] Folder `logs` sudah dibuat dan permissions di-set ke 755
- [ ] File `.htaccess` sudah diupload

### Database Setup
- [ ] Database sudah dibuat di InfinityFree Control Panel
- [ ] File `database/schema.sql` sudah diimport ke database
- [ ] Kredensial database sudah benar di `config/database.php`
- [ ] Test koneksi database berhasil

### Security
- [ ] Password default admin sudah diubah
- [ ] File sensitif sudah dilindungi (.htaccess)
- [ ] Error reporting sudah OFF (production mode)
- [ ] File contoh sudah dihapus (jika tidak diperlukan)

## Setelah Deploy

### Testing
- [ ] Login sebagai admin berhasil
- [ ] Dashboard admin dapat diakses
- [ ] Manajemen pengguna berfungsi
- [ ] Manajemen kategori berfungsi
- [ ] Manajemen transaksi berfungsi
- [ ] Login sebagai user berhasil
- [ ] Dashboard user dengan grafik berfungsi
- [ ] Transaksi user berfungsi
- [ ] Kategori user berfungsi
- [ ] Budget management berfungsi
- [ ] Login sebagai auditor berhasil
- [ ] View-only access auditor berfungsi

### Performance
- [ ] Halaman load dengan cepat
- [ ] Tidak ada error di browser console
- [ ] Grafik Chart.js tampil dengan benar
- [ ] Form submission berfungsi

### Security Check
- [ ] Error tidak ditampilkan ke user (hanya di log)
- [ ] File config tidak dapat diakses langsung
- [ ] Log files tidak dapat diakses langsung
- [ ] Session berfungsi dengan benar
- [ ] Logout berfungsi

### Monitoring
- [ ] Error log dapat diakses (jika perlu)
- [ ] Security log dapat diakses (jika perlu)
- [ ] Tidak ada error di error log setelah testing

## Post-Deployment

### Maintenance
- [ ] Backup database pertama sudah dibuat
- [ ] Schedule backup database rutin (jika memungkinkan)
- [ ] Monitor error logs secara berkala
- [ ] Update password secara berkala
- [ ] Review security logs secara berkala

### Documentation
- [ ] Dokumentasi sudah disimpan
- [ ] Kredensial database sudah disimpan dengan aman
- [ ] Backup location sudah dicatat

## Troubleshooting Common Issues

### Issue: Database connection failed
**Solution:**
- Periksa kredensial di `config/database.php`
- Pastikan database sudah dibuat
- Pastikan host, username, password benar

### Issue: Permission denied untuk logs
**Solution:**
- Set permissions folder `logs` ke 755 atau 777
- Pastikan folder `logs` ada

### Issue: Session tidak berfungsi
**Solution:**
- InfinityFree biasanya sudah mengatur ini
- Pastikan tidak ada error di error log

### Issue: Grafik tidak tampil
**Solution:**
- Periksa koneksi internet (Chart.js dari CDN)
- Periksa browser console untuk error
- Pastikan JavaScript enabled

## Kontak Support

Jika mengalami masalah yang tidak dapat diselesaikan:
1. Periksa error log di `logs/error.log`
2. Periksa security log di `logs/security.log`
3. Hubungi support InfinityFree untuk masalah hosting
4. Review dokumentasi di `INSTALL.md` dan `SECURITY.md`

