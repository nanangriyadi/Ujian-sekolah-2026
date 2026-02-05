# 📂 BAGAN STRUKTUR FOLDER - SISTEM UJIAN ONLINE

## 🗂️ STRUKTUR LENGKAP

```
📁 ujian-online/                          # ROOT FOLDER (Copy ke htdocs)
│
├── 📄 README.md                          # Dokumentasi lengkap sistem
├── 📄 QUICK_START.md                     # Panduan instalasi cepat (5 menit)
├── 📄 DATABASE_DOC.md                    # Dokumentasi struktur database detail
│
├── 📄 config.php                         # ⚙️ Konfigurasi database & helper functions
├── 📄 database.sql                       # 🗄️ File SQL untuk import database
│
├── 📄 index.php                          # 🏠 Halaman utama (daftar ujian siswa)
├── 📄 ujian.php                          # 📝 Halaman mengerjakan ujian
├── 📄 simpan-hasil.php                   # 💾 API endpoint untuk simpan hasil ujian
│
└── 📁 admin/                             # FOLDER ADMIN PANEL
    ├── 📄 login.php                      # 🔐 Halaman login admin
    ├── 📄 logout.php                     # 🚪 Logout admin
    ├── 📄 sidebar.php                    # 🧩 Component sidebar (reusable)
    │
    ├── 📄 index.php                      # 📊 Dashboard admin
    ├── 📄 kelas.php                      # 🏫 Kelola kelas (CRUD)
    ├── 📄 ujian.php                      # 📝 Kelola ujian (CRUD)
    ├── 📄 soal.php                       # ❓ Kelola soal (CRUD unlimited)
    ├── 📄 siswa.php                      # 👨‍🎓 Kelola siswa (CRUD + reset password)
    │
    ├── 📄 hasil.php                      # 📊 Lihat hasil ujian (dengan filter)
    ├── 📄 get-detail.php                 # 🔍 AJAX endpoint detail hasil
    └── 📄 download-pdf.php               # 📄 Generate & download PDF hasil
```

---

## 🎯 PENJELASAN PER FILE

### 📂 ROOT LEVEL (Frontend - Siswa)

#### 📄 config.php
**Fungsi:** Konfigurasi sistem dan helper functions
- Database connection (class Database)
- Session management
- Helper functions (redirect, getMessage, formatTanggal, dll)
- Authentication check (isAdminLoggedIn, isSiswaLoggedIn)

**Edit jika:**
- Mengubah password database
- Mengubah nama database
- Menambah helper function baru

---

#### 📄 database.sql
**Fungsi:** Schema database dan data sample
**Isi:**
- CREATE DATABASE ujian_online
- 7 Tabel (admin, kelas, ujian, soal, siswa, hasil_ujian, detail_jawaban)
- Data sample (admin, kelas 1-6, 1 ujian, 20 soal, 2 siswa)

**Cara pakai:**
1. Buka phpMyAdmin
2. Import file ini
3. Selesai!

---

#### 📄 index.php
**Fungsi:** Halaman landing siswa - daftar ujian
**Fitur:**
- Tampilkan semua ujian aktif
- Dikelompokkan per kelas
- Info: jumlah soal, durasi, KKM
- Link ke halaman ujian

**Flow:**
```
User buka → Query ujian aktif → Group by kelas → Tampilkan card
```

---

#### 📄 ujian.php
**Fungsi:** Halaman mengerjakan ujian
**URL:** `ujian.php?id=1`

**Fitur:**
- Login dengan nama (simple auth)
- Fullscreen mode
- Timer countdown
- Progress bar
- Shuffle soal
- Sound effect

**Flow:**
```
1. User input nama
2. Load soal dari database
3. Shuffle soal (random order)
4. Start timer
5. User jawab
6. Submit → Kirim ke simpan-hasil.php
7. Tampilkan nilai
```

---

#### 📄 simpan-hasil.php
**Fungsi:** API endpoint untuk simpan hasil ujian
**Method:** POST
**Input:**
- nama_siswa
- ujian_id
- kelas_id
- jumlah_benar, jumlah_salah, nilai
- durasi_pengerjaan
- jawaban (JSON array)

**Proses:**
1. Cek/buat siswa di database
2. Insert ke hasil_ujian
3. Insert detail_jawaban (loop per soal)
4. Return JSON response

**Output:** `{success: true/false, message: "..."}`

---

### 📂 ADMIN FOLDER

#### 📄 admin/login.php
**Fungsi:** Halaman login admin
- Form username & password
- Validasi ke tabel admin
- Password verification (hashed)
- Set session admin_id

**Default login:**
```
Username: admin
Password: password
```

---

#### 📄 admin/logout.php
**Fungsi:** Logout admin
- session_destroy()
- Redirect ke login.php

---

#### 📄 admin/sidebar.php
**Fungsi:** Component sidebar navigation
**Reusable di semua halaman admin**

**Menu:**
- Dashboard
- Kelola Kelas
- Kelola Ujian
- Kelola Soal
- Kelola Siswa
- Hasil Ujian
- Logout

**Cara pakai:**
```php
<?php include 'sidebar.php'; ?>
```

---

#### 📄 admin/index.php (Dashboard)
**Fungsi:** Dashboard admin dengan statistik

**Statistik yang ditampilkan:**
- Total siswa aktif
- Total ujian aktif
- Total soal
- Total hasil ujian
- 10 hasil ujian terbaru
- Rata-rata nilai per kelas

**Query:** JOIN multiple tables untuk statistik

---

#### 📄 admin/kelas.php
**Fungsi:** Kelola kelas (CRUD)

**Fitur:**
- Tambah kelas baru
- Edit kelas
- Hapus kelas (jika tidak ada siswa)
- Tampilkan jumlah siswa per kelas

**Validasi:**
- Tidak bisa hapus kelas yang masih punya siswa

---

#### 📄 admin/ujian.php
**Fungsi:** Kelola ujian (CRUD)

**Fitur:**
- Tambah ujian baru
- Edit ujian
- Hapus ujian (cascade delete soal)
- Set status aktif/nonaktif
- Tampilkan jumlah soal per ujian

**Field:**
- Judul, Deskripsi
- Kelas (dropdown dari tabel kelas)
- Durasi (menit)
- KKM/Passing Grade
- Status

---

#### 📄 admin/soal.php
**Fungsi:** Kelola soal (CRUD UNLIMITED)

**Fitur:**
- Pilih ujian (dropdown)
- Tambah soal unlimited (tidak terbatas)
- Edit soal
- Hapus soal
- Preview soal dengan jawaban benar highlighted

**Field per soal:**
- Pertanyaan
- Pilihan A, B, C, D
- Jawaban benar (a/b/c/d)
- Pembahasan (opsional)

**Display:**
- Soal ditampilkan dengan urutan
- Jawaban benar diberi warna hijau
- Easy to read layout

---

#### 📄 admin/siswa.php
**Fungsi:** Kelola siswa (CRUD + Extra)

**Fitur:**
- Tambah siswa baru
- Edit siswa
- Hapus siswa (cascade delete hasil ujian)
- Reset password ke "password"
- Set status aktif/nonaktif

**Field:**
- Nama lengkap
- NISN (unique)
- Kelas (dropdown)
- Email
- Password (auto-hashed)
- Status

---

#### 📄 admin/hasil.php
**Fungsi:** Lihat & filter hasil ujian

**Fitur:**
- Statistik: Total hasil, Rata-rata, Lulus, Tidak lulus
- Filter: Kelas, Ujian, Cari nama/NISN
- Tabel hasil dengan info lengkap
- Aksi per hasil:
  * 👁️ Lihat detail (modal)
  * 📄 Download PDF
  * 🗑️ Hapus hasil

**Modal Detail:**
- Info siswa & ujian
- Summary nilai
- Detail jawaban per soal
- Button: Download PDF, Reset Login Siswa

---

#### 📄 admin/get-detail.php
**Fungsi:** AJAX endpoint untuk detail hasil
**Method:** GET
**Input:** `id` (hasil_ujian_id)

**Output:** HTML content untuk modal
- Data siswa
- Score summary
- Detail jawaban semua soal

**Dipanggil oleh:**
- hasil.php via AJAX fetch()

---

#### 📄 admin/download-pdf.php
**Fungsi:** Generate PDF hasil ujian
**Method:** GET
**Input:** `id` (hasil_ujian_id)

**Output:** HTML page yang bisa di-print ke PDF

**Isi PDF:**
- Header: Logo, Judul ujian
- Info siswa: Nama, NISN, Kelas, Tanggal
- Score box: Nilai besar
- Status: Lulus/Tidak Lulus
- Detail jawaban semua soal
- Footer: Timestamp print

**Cara pakai:**
1. Klik icon 📄 di hasil.php
2. Browser buka tab baru
3. Ctrl+P untuk print
4. Save as PDF

---

## 🔄 FLOW LENGKAP SISTEM

### 1️⃣ INSTALASI
```
1. Download sistem
2. Copy ke C:\xampp\htdocs\ujian-online\
3. Import database.sql ke phpMyAdmin
4. Buka http://localhost/ujian-online/
```

### 2️⃣ ADMIN SETUP
```
1. Login admin (admin/password)
2. Kelola Kelas → Buat kelas baru
3. Kelola Ujian → Buat ujian untuk kelas
4. Kelola Soal → Tambah soal untuk ujian
5. (Opsional) Kelola Siswa → Tambah siswa manual
```

### 3️⃣ SISWA MENGERJAKAN
```
1. Buka index.php
2. Pilih ujian sesuai kelas
3. Input nama lengkap
4. Kerjakan soal (timer aktif)
5. Klik "Selesai & Kirim"
6. Lihat nilai & status
```

### 4️⃣ ADMIN CEK HASIL
```
1. Login admin
2. Menu: Hasil Ujian
3. (Opsional) Filter kelas/ujian
4. Lihat tabel hasil
5. Klik 👁️ untuk detail
6. Klik 📄 untuk download PDF
```

---

## 🎨 DESAIN & STYLING

### Framework: Tailwind CSS (via CDN)
- No compilation needed
- Utility-first CSS
- Responsive by default

### Color Scheme:
```
Primary: Blue (#2563eb)
Secondary: Purple (#7c3aed)
Success: Green (#10b981)
Danger: Red (#ef4444)
Warning: Orange (#f59e0b)
```

### Components:
- Cards dengan shadow & hover effect
- Gradient backgrounds
- Rounded corners (2xl)
- Modal popups
- Responsive tables
- Progress bars
- Badges & pills

---

## 🔧 KUSTOMISASI

### 1. Ubah Tema Warna
Cari & replace di semua file:
```
bg-blue-600 → bg-green-600
from-blue-500 → from-red-500
```

### 2. Tambah Field di Siswa
1. ALTER TABLE siswa ADD COLUMN ...
2. Edit admin/siswa.php (form tambah/edit)
3. Update INSERT/UPDATE query

### 3. Tambah Menu Admin
1. Edit admin/sidebar.php
2. Tambah <li> baru
3. Buat file baru di folder admin/
4. Include sidebar.php di file baru

### 4. Custom Password Rules
Edit config.php:
```php
function generatePassword($length = 12) {
    // Custom rules
}
```

---

## 📊 PERFORMANCE TIPS

1. **Index Database:**
   - Sudah optimal (PK & FK auto-indexed)

2. **Cache:**
   - Bisa tambah caching untuk query statistik
   - Gunakan Redis/Memcached

3. **Pagination:**
   - Tambah LIMIT & OFFSET di query hasil ujian
   - Gunakan AJAX untuk load more

4. **Image Optimization:**
   - Compress logo/images
   - Use WebP format

---

## 🔒 SECURITY CHECKLIST

✅ Password hashing (bcrypt)
✅ SQL injection prevention (prepared statements)
✅ XSS protection (htmlspecialchars)
✅ Session hijacking prevention
✅ CSRF protection (bisa ditambahkan)
✅ Input validation
✅ File upload validation (jika ditambahkan)

---

## 📞 SUPPORT & CONTACT

Jika ada pertanyaan atau butuh bantuan:
1. Baca README.md
2. Baca QUICK_START.md
3. Baca DATABASE_DOC.md
4. Cek browser console (F12) untuk error
5. Hubungi administrator sistem

---

**🎉 Selamat menggunakan Sistem Ujian Online!**

**Dibuat dengan ❤️ menggunakan:**
- PHP 7.4+
- MySQL 5.7+
- Tailwind CSS 3
- Vanilla JavaScript
