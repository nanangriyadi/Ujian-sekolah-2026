# 🚀 QUICK START GUIDE

## Instalasi Cepat (5 Menit)

### 1️⃣ Persiapan
- Download & Install XAMPP: https://www.apachefriends.org/
- Jalankan Apache & MySQL dari XAMPP Control Panel

### 2️⃣ Setup Database
```
1. Buka browser, ketik: http://localhost/phpmyadmin
2. Klik "New" untuk buat database baru
3. Nama database: ujian_online
4. Klik tab "Import"
5. Pilih file: database.sql
6. Klik "Go"
```

### 3️⃣ Setup Files
```
1. Copy folder "ujian-online" ke:
   C:\xampp\htdocs\ujian-online\

2. Selesai! Tidak perlu setting apapun lagi.
```

### 4️⃣ Akses Sistem
```
Frontend Siswa:
http://localhost/ujian-online/

Admin Panel:
http://localhost/ujian-online/admin/
Username: admin
Password: password
```

## ✅ Test Sistem

1. **Test Frontend:**
   - Buka http://localhost/ujian-online/
   - Pilih ujian "Ujian IPA - Bunyi & Pendengaran"
   - Masukkan nama: "Test Siswa"
   - Klik "Mulai Ujian"

2. **Test Admin:**
   - Buka http://localhost/ujian-online/admin/
   - Login dengan admin/password
   - Lihat dashboard
   - Cek hasil ujian

## 🎯 Langkah Selanjutnya

1. **Ganti Password Admin:**
   - Login sebagai admin
   - (Untuk sekarang edit manual di database)

2. **Tambah Kelas Baru:**
   - Menu: Kelola Kelas
   - Klik "Tambah Kelas"

3. **Tambah Ujian Baru:**
   - Menu: Kelola Ujian
   - Klik "Tambah Ujian"
   - Pilih kelas yang sudah dibuat

4. **Tambah Soal:**
   - Menu: Kelola Soal
   - Pilih ujian
   - Klik "Tambah Soal"
   - Input soal sebanyak yang diinginkan (unlimited)

5. **Tambah Siswa:**
   - Menu: Kelola Siswa
   - Klik "Tambah Siswa"
   - Password default: "password"

## 🔥 Fitur-Fitur Utama

### ADMIN:
✅ Dashboard statistik real-time
✅ Kelola kelas, ujian, soal, siswa
✅ Filter hasil ujian
✅ Download PDF hasil ujian
✅ Reset login siswa
✅ Unlimited soal per ujian

### SISWA:
✅ Pilih ujian sesuai kelas
✅ Timer countdown
✅ Progress bar
✅ Fullscreen mode
✅ Auto save hasil
✅ Lihat nilai langsung

## ❓ Troubleshooting

**Error: Database connection failed**
- Cek MySQL sudah running di XAMPP
- Cek nama database = ujian_online

**Error: Page not found**
- Cek folder ada di C:\xampp\htdocs\ujian-online\
- Cek Apache sudah running di XAMPP

**Sidebar tidak muncul**
- Normal, refresh browser (Ctrl+F5)

## 📞 Bantuan

Baca file README.md untuk dokumentasi lengkap!

---
**Happy Testing! 🎉**
