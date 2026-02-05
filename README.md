# SISTEM UJIAN ONLINE - DOKUMENTASI LENGKAP

## 📋 DESKRIPSI SISTEM

Sistem Ujian Online berbasis web dengan fitur lengkap untuk admin dan siswa. Sistem ini menggunakan PHP native dengan database MySQL dan desain modern menggunakan Tailwind CSS.

## ✨ FITUR UTAMA

### Admin Panel:
- ✅ Dashboard dengan statistik lengkap
- ✅ Kelola Kelas (CRUD)
- ✅ Kelola Ujian (CRUD) dengan pengaturan per kelas
- ✅ Kelola Soal (CRUD) dengan jumlah unlimited
- ✅ Kelola Siswa (CRUD) dengan reset password
- ✅ Lihat Hasil Ujian dengan filter
- ✅ Download Hasil Ujian ke PDF
- ✅ Reset Login Siswa (menghapus semua hasil ujian siswa)
- ✅ Sidebar navigasi yang responsive
- ✅ Desain modern dengan efek hover

### Frontend Siswa:
- ✅ Pilih ujian sesuai kelas
- ✅ Fullscreen mode saat ujian
- ✅ Timer countdown
- ✅ Progress bar
- ✅ Shuffle soal
- ✅ Auto save hasil ke database
- ✅ Tampilan hasil dengan konfetti jika lulus

## 📁 STRUKTUR FOLDER

```
ujian-online/
│
├── admin/                          # Folder Admin Panel
│   ├── index.php                   # Dashboard admin
│   ├── login.php                   # Login admin
│   ├── logout.php                  # Logout admin
│   ├── sidebar.php                 # Sidebar component
│   ├── kelas.php                   # Kelola kelas
│   ├── ujian.php                   # Kelola ujian
│   ├── soal.php                    # Kelola soal
│   ├── siswa.php                   # Kelola siswa
│   ├── hasil.php                   # Lihat hasil ujian
│   ├── get-detail.php              # Detail hasil ujian (AJAX)
│   └── download-pdf.php            # Generate PDF hasil ujian
│
├── config.php                      # Konfigurasi database & fungsi helper
├── index.php                       # Halaman utama (daftar ujian)
├── ujian.php                       # Halaman mengerjakan ujian
├── simpan-hasil.php                # API simpan hasil ujian
├── database.sql                    # Database schema & data sample
└── README.md                       # Dokumentasi (file ini)
```

## 🗄️ DATABASE SCHEMA

### Tabel yang digunakan:
1. **admin** - Data administrator
2. **kelas** - Data kelas/tingkatan
3. **ujian** - Data paket ujian
4. **soal** - Bank soal ujian
5. **siswa** - Data siswa
6. **hasil_ujian** - Hasil ujian siswa
7. **detail_jawaban** - Detail jawaban per soal

## 🚀 CARA INSTALASI

### 1. Persiapan Server
- Install XAMPP / WAMPP / LAMPP
- Pastikan Apache dan MySQL aktif

### 2. Setup Database
```sql
1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru: "ujian_online"
3. Import dari folder database file ujian_online.sql
```

### 3. Setup Files
```bash
1. Copy folder "ujian-online" ke dalam folder htdocs (XAMPP) atau www (WAMPP)
   Contoh: C:\xampp\htdocs\ujian-online\

2. Edit file config.php jika perlu mengubah setting database:
   - DB_HOST (default: localhost)
   - DB_USER (default: root)
   - DB_PASS (default: kosong)
   - DB_NAME (default: ujian_online)
```

### 4. Akses Sistem
```
Frontend (Siswa): http://localhost/ujian-online/
Admin Panel: http://localhost/ujian-online/admin/

Login Admin:
Username: admin
Password: password
```

## 📖 PANDUAN PENGGUNAAN

### A. ADMIN PANEL

#### 1. Login Admin
- Akses: `http://localhost/ujian-online/admin/`
- Username: `admin`
- Password: `password`

#### 2. Kelola Kelas
- Menu: Kelola Kelas
- Fungsi: Tambah, Edit, Hapus kelas
- **Catatan**: Kelas tidak bisa dihapus jika masih ada siswa

#### 3. Kelola Ujian
- Menu: Kelola Ujian
- Klik "Tambah Ujian"
- Isi: Judul, Deskripsi, Pilih Kelas, Durasi, KKM
- Status: Aktif/Nonaktif

#### 4. Kelola Soal
- Menu: Kelola Soal
- Pilih ujian yang ingin ditambahkan soal
- Klik "Tambah Soal"
- Isi pertanyaan dan 4 pilihan jawaban (A, B, C, D)
- Pilih jawaban yang benar
- Soal bisa unlimited (tidak terbatas)

#### 5. Kelola Siswa
- Menu: Kelola Siswa
- Tambah siswa dengan NISN, Nama, Kelas
- Password default: "password"
- Fitur Reset Password tersedia
- Status: Aktif/Nonaktif

#### 6. Lihat Hasil Ujian
- Menu: Hasil Ujian
- Filter berdasarkan: Kelas, Ujian, Nama/NISN
- Aksi tersedia:
  * 👁️ Lihat Detail (modal popup)
  * 📄 Download PDF
  * 🗑️ Hapus hasil
  * 🔄 Reset Login Siswa (dalam detail modal)

#### 7. Download PDF
- Klik icon 📄 pada hasil ujian
- PDF berisi: Info siswa, nilai, status lulus/tidak lulus, detail jawaban
- Bisa dicetak atau disimpan

#### 8. Reset Login Siswa
- Masuk ke Detail Hasil Ujian
- Klik tombol "Reset Login Siswa"
- **Peringatan**: Semua hasil ujian siswa akan terhapus!

### B. FRONTEND SISWA

#### 1. Memilih Ujian
- Akses: `http://localhost/ujian-online/`
- Pilih ujian sesuai kelas
- Lihat info: Jumlah soal, Durasi, KKM

#### 2. Mengerjakan Ujian
- Klik "Mulai Ujian"
- Masukkan Nama Lengkap
- Otomatis masuk fullscreen mode
- Kerjakan semua soal
- Perhatikan timer

#### 3. Menyelesaikan Ujian
- Klik "Selesai & Kirim"
- Konfirmasi pengiriman
- Lihat hasil dan status lulus/tidak lulus
- Hasil otomatis tersimpan di database

## 🔧 KUSTOMISASI

### Mengubah Tema Warna
Edit file yang ingin diubah dan cari kelas Tailwind CSS:
```
bg-blue-600 → bg-green-600 (ubah warna primary)
from-blue-500 to-purple-600 → from-red-500 to-pink-600 (gradient)
```

### Menambah Tingkat Kelas
Edit file `admin/kelas.php` dan `admin/siswa.php`:
```php
<?php for ($i = 1; $i <= 12; $i++): ?> // Ubah 6 menjadi 12 untuk SMP/SMA
```

### Mengubah Durasi Timer
Default durasi diambil dari database tabel `ujian`.
Bisa diubah per ujian di menu "Kelola Ujian".

## 🔐 KEAMANAN

1. **Password Hashing**: Menggunakan password_hash() PHP
2. **SQL Injection Protection**: Menggunakan Prepared Statements
3. **Session Management**: Session-based authentication
4. **XSS Protection**: htmlspecialchars() pada output

## 📱 FITUR RESPONSIVE

- ✅ Desktop (1920px+)
- ✅ Laptop (1366px+)
- ✅ Tablet (768px+)
- ✅ Mobile (320px+)

## 🐛 TROUBLESHOOTING

### 1. Error Database Connection
```
Solusi:
- Cek apakah MySQL sudah running
- Cek username/password di config.php
- Cek nama database sudah dibuat
```

### 2. Sidebar Tidak Muncul
```
Solusi:
- Cek apakah file sidebar.php ada di folder admin/
- Cek include path di setiap halaman admin
```

### 3. PDF Tidak Muncul
```
Solusi:
- Pastikan browser mendukung print to PDF
- Coba browser lain (Chrome/Firefox)
- Tekan Ctrl+P untuk print manual
```

### 4. Ujian Tidak Tersimpan
```
Solusi:
- Cek koneksi internet
- Buka browser console (F12) untuk lihat error
- Cek file simpan-hasil.php bisa diakses
```

## 📊 DATA DEFAULT

### Admin:
- Username: `admin`
- Password: `password`

### Kelas:
- Kelas 1 - 6 (SD)

### Ujian Sample:
- Ujian IPA - Bunyi & Pendengaran (Kelas 4)
- 20 Soal

### Siswa Sample:
- Budi Santoso (Kelas 4)
- Ani Wijaya (Kelas 4)
- Password: `password`

## 🆘 SUPPORT

Jika mengalami masalah:
1. Baca dokumentasi dengan teliti
2. Cek troubleshooting
3. Cek error log di browser console (F12)
4. Hubungi administrator sistem

## 📝 CATATAN PENTING

1. **Backup Database**: Lakukan backup database secara berkala
2. **Update Password**: Ganti password admin setelah instalasi
3. **Browser Compatibility**: Gunakan browser modern (Chrome, Firefox, Edge)
4. **File Permission**: Pastikan folder memiliki permission yang tepat
5. **PHP Version**: Minimum PHP 7.4

## 📄 LISENSI

Sistem ini dibuat untuk keperluan pendidikan dan dapat dimodifikasi sesuai kebutuhan.

## 🎉 SELAMAT MENGGUNAKAN!

Sistem Ujian Online siap digunakan. Jika ada pertanyaan atau saran, silakan hubungi administrator.

---
**© 2024 Sistem Ujian Online - All Rights Reserved**
