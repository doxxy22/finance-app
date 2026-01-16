# Cara Mengatasi "Dangerous Site" Warning di Chrome

## ⚠️ Masalah: Chrome Menandai Website sebagai "Dangerous"

Ini terjadi karena website Anda belum menggunakan **HTTPS (SSL Certificate)**.

## ✅ Solusi Cepat

### Step 1: Aktifkan SSL di InfinityFree (PENTING!)

1. **Login ke InfinityFree Control Panel**
   - Buka: https://www.infinityfree.net
   - Login dengan akun Anda

2. **Pilih Website Anda**
   - Klik "Website Manager"
   - Pilih: `dompetkita.infinityfreeapp.com`

3. **Aktifkan SSL**
   - Cari menu **"SSL"** atau **"Security"**
   - Klik **"Enable SSL"** atau **"Activate SSL"**
   - Pilih **"Let's Encrypt"** (gratis)
   - **Tunggu 5-15 menit** sampai SSL aktif

4. **Verifikasi**
   - Setelah aktif, akan ada ikon **gembok hijau** ✅
   - Status: **"Active"** atau **"Enabled"**

### Step 2: Test Website

1. **Buka dengan HTTPS:**
   ```
   https://dompetkita.infinityfreeapp.com
   ```

2. **Pastikan:**
   - ✅ Ada ikon **gembok hijau** di address bar
   - ✅ Tidak ada tulisan "Not Secure"
   - ✅ URL dimulai dengan `https://`

3. **Test Redirect:**
   - Buka: `http://dompetkita.infinityfreeapp.com` (tanpa s)
   - Harus otomatis redirect ke `https://`

### Step 3: Clear Browser Cache

1. **Chrome:**
   - Tekan `Ctrl + Shift + Delete`
   - Pilih "Cached images and files"
   - Klik "Clear data"

2. **Atau gunakan Incognito Mode:**
   - Tekan `Ctrl + Shift + N`
   - Buka website di incognito window

### Step 4: Tunggu Google Update (1-7 Hari)

Setelah SSL aktif, Google perlu waktu untuk:
- Update status website di Safe Browsing
- Remove warning "Dangerous"
- Biasanya 1-7 hari

## 🔧 File yang Sudah Diperbaiki

File `.htaccess` sudah dikonfigurasi untuk:
- ✅ Force redirect HTTP → HTTPS
- ✅ Security headers
- ✅ HSTS (HTTP Strict Transport Security)

**Catatan:** Jika SSL belum aktif di InfinityFree, jangan aktifkan redirect dulu (akan error).

## 📋 Checklist

Setelah SSL aktif:

- [ ] SSL aktif di InfinityFree Control Panel
- [ ] Website bisa diakses dengan HTTPS
- [ ] Ada ikon gembok hijau di browser
- [ ] HTTP redirect ke HTTPS
- [ ] Clear browser cache
- [ ] Test di incognito mode

## ⏱️ Timeline

1. **Aktifkan SSL:** 5-15 menit
2. **Test Website:** Langsung setelah SSL aktif
3. **Google Update:** 1-7 hari (otomatis)

## 🆘 Masih Error?

### Error: "Redirect Loop"
- Pastikan SSL benar-benar aktif
- Tunggu 15-30 menit
- Clear cache browser

### Error: "SSL Certificate Error"
- Tunggu beberapa jam untuk propagasi
- Pastikan domain terverifikasi

### Masih "Dangerous" Setelah 7 Hari?
- Submit ke Google Search Console
- Cek di: https://transparencyreport.google.com/safe-browsing/search

## 📞 Support

Jika masih bermasalah:
1. Cek status SSL di InfinityFree
2. Hubungi support InfinityFree
3. Lihat file `SSL_SETUP.md` untuk detail lengkap

---

**PENTING:** SSL di InfinityFree adalah **GRATIS** via Let's Encrypt. Tidak perlu membayar!


