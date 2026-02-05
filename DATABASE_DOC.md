# 📊 STRUKTUR DATABASE - DOKUMENTASI LENGKAP

## Database: ujian_online

### 📌 DIAGRAM RELASI TABEL

```
┌─────────────┐         ┌─────────────┐         ┌─────────────┐
│    admin    │         │    kelas    │         │    ujian    │
├─────────────┤         ├─────────────┤         ├─────────────┤
│ id (PK)     │         │ id (PK)     │◄────────│ kelas_id(FK)│
│ username    │         │ nama_kelas  │         │ judul       │
│ password    │         │ tingkat     │         │ durasi      │
│ nama_lengkap│         │ deskripsi   │         └─────────────┘
└─────────────┘         └─────────────┘                │
                               │                       │
                               │                       ▼
                        ┌──────▼──────┐        ┌─────────────┐
                        │    siswa    │        │    soal     │
                        ├─────────────┤        ├─────────────┤
                        │ id (PK)     │        │ id (PK)     │
                        │ kelas_id(FK)│        │ ujian_id(FK)│
                        │ nama_lengkap│        │ pertanyaan  │
                        │ nisn        │        │ pilihan_a   │
                        │ password    │        │ pilihan_b   │
                        └─────────────┘        │ pilihan_c   │
                               │               │ pilihan_d   │
                               │               │ jawaban_benar│
                               ▼               └─────────────┘
                        ┌─────────────┐               │
                        │hasil_ujian  │               │
                        ├─────────────┤               │
                        │ id (PK)     │               │
                        │ siswa_id(FK)│               │
                        │ ujian_id(FK)│               │
                        │ nilai       │               │
                        │ jumlah_benar│               │
                        └─────────────┘               │
                               │                      │
                               ▼                      │
                        ┌─────────────┐               │
                        │detail_jawaban│◄─────────────┘
                        ├─────────────┤
                        │ id (PK)     │
                        │ hasil_ujian_id(FK)│
                        │ soal_id (FK)│
                        │ jawaban     │
                        │ is_benar    │
                        └─────────────┘
```

## 📋 DETAIL TABEL

### 1. Tabel: admin
**Fungsi:** Menyimpan data administrator sistem

| Field | Type | Keterangan |
|-------|------|------------|
| id | INT AUTO_INCREMENT | Primary Key |
| username | VARCHAR(50) UNIQUE | Username untuk login |
| password | VARCHAR(255) | Password (hashed) |
| nama_lengkap | VARCHAR(100) | Nama lengkap admin |
| email | VARCHAR(100) | Email admin |
| created_at | TIMESTAMP | Waktu pembuatan |

**Contoh Data:**
```
id: 1
username: admin
password: $2y$10$... (hashed: password)
nama_lengkap: Administrator
email: admin@ujian.com
```

---

### 2. Tabel: kelas
**Fungsi:** Menyimpan data kelas/tingkatan

| Field | Type | Keterangan |
|-------|------|------------|
| id | INT AUTO_INCREMENT | Primary Key |
| nama_kelas | VARCHAR(50) | Nama kelas (Kelas 4, 5, dst) |
| tingkat | INT | Level/tingkat (1-6 untuk SD) |
| deskripsi | TEXT | Deskripsi kelas |
| created_at | TIMESTAMP | Waktu pembuatan |

**Contoh Data:**
```
id: 4
nama_kelas: Kelas 4
tingkat: 4
deskripsi: Kelas 4 SD
```

---

### 3. Tabel: ujian
**Fungsi:** Menyimpan data paket ujian

| Field | Type | Keterangan |
|-------|------|------------|
| id | INT AUTO_INCREMENT | Primary Key |
| judul | VARCHAR(200) | Judul ujian |
| deskripsi | TEXT | Deskripsi ujian |
| kelas_id | INT FK | Relasi ke tabel kelas |
| durasi | INT | Durasi dalam menit |
| passing_grade | INT | Nilai KKM (default 70) |
| status | ENUM | 'aktif' / 'nonaktif' |
| created_at | TIMESTAMP | Waktu pembuatan |

**Relasi:**
- `kelas_id` → `kelas.id` (ON DELETE CASCADE)

**Contoh Data:**
```
id: 1
judul: Ujian IPA - Bunyi & Pendengaran
deskripsi: Ujian tema bunyi dan pendengaran
kelas_id: 4
durasi: 30
passing_grade: 70
status: aktif
```

---

### 4. Tabel: soal
**Fungsi:** Menyimpan bank soal ujian

| Field | Type | Keterangan |
|-------|------|------------|
| id | INT AUTO_INCREMENT | Primary Key |
| ujian_id | INT FK | Relasi ke tabel ujian |
| pertanyaan | TEXT | Isi pertanyaan |
| pilihan_a | TEXT | Pilihan jawaban A |
| pilihan_b | TEXT | Pilihan jawaban B |
| pilihan_c | TEXT | Pilihan jawaban C |
| pilihan_d | TEXT | Pilihan jawaban D |
| jawaban_benar | ENUM | 'a', 'b', 'c', atau 'd' |
| pembahasan | TEXT | Pembahasan (opsional) |
| urutan | INT | Urutan soal |
| created_at | TIMESTAMP | Waktu pembuatan |

**Relasi:**
- `ujian_id` → `ujian.id` (ON DELETE CASCADE)

**Contoh Data:**
```
id: 1
ujian_id: 1
pertanyaan: Bunyi dihasilkan oleh benda yang...
pilihan_a: Bergetar
pilihan_b: Diam
pilihan_c: Berpindah
pilihan_d: Panas
jawaban_benar: a
urutan: 1
```

---

### 5. Tabel: siswa
**Fungsi:** Menyimpan data siswa

| Field | Type | Keterangan |
|-------|------|------------|
| id | INT AUTO_INCREMENT | Primary Key |
| nama_lengkap | VARCHAR(100) | Nama lengkap siswa |
| nisn | VARCHAR(20) UNIQUE | NISN siswa |
| kelas_id | INT FK | Relasi ke tabel kelas |
| email | VARCHAR(100) | Email siswa |
| password | VARCHAR(255) | Password (hashed) |
| status | ENUM | 'aktif' / 'nonaktif' |
| created_at | TIMESTAMP | Waktu pembuatan |

**Relasi:**
- `kelas_id` → `kelas.id` (ON DELETE CASCADE)

**Contoh Data:**
```
id: 1
nama_lengkap: Budi Santoso
nisn: 1234567890
kelas_id: 4
email: budi@student.com
password: $2y$10$... (hashed: password)
status: aktif
```

**Catatan Penting:**
- Siswa bisa dibuat otomatis saat mengerjakan ujian
- NISN auto-generated jika belum ada: AUTO{timestamp}{random}
- Password default: "password"

---

### 6. Tabel: hasil_ujian
**Fungsi:** Menyimpan hasil ujian siswa

| Field | Type | Keterangan |
|-------|------|------------|
| id | INT AUTO_INCREMENT | Primary Key |
| siswa_id | INT FK | Relasi ke tabel siswa |
| ujian_id | INT FK | Relasi ke tabel ujian |
| nama_siswa | VARCHAR(100) | Nama siswa (denormalized) |
| jumlah_benar | INT | Jumlah jawaban benar |
| jumlah_salah | INT | Jumlah jawaban salah |
| nilai | INT | Nilai (0-100) |
| waktu_mulai | DATETIME | Waktu mulai ujian |
| waktu_selesai | DATETIME | Waktu selesai ujian |
| durasi_pengerjaan | INT | Durasi dalam detik |
| status | ENUM | 'sedang_mengerjakan' / 'selesai' |
| created_at | TIMESTAMP | Waktu pembuatan |

**Relasi:**
- `siswa_id` → `siswa.id` (ON DELETE CASCADE)
- `ujian_id` → `ujian.id` (ON DELETE CASCADE)

**Contoh Data:**
```
id: 1
siswa_id: 1
ujian_id: 1
nama_siswa: Budi Santoso
jumlah_benar: 18
jumlah_salah: 2
nilai: 90
waktu_mulai: 2024-02-04 10:00:00
waktu_selesai: 2024-02-04 10:25:00
durasi_pengerjaan: 1500 (25 menit)
status: selesai
```

---

### 7. Tabel: detail_jawaban
**Fungsi:** Menyimpan detail jawaban per soal

| Field | Type | Keterangan |
|-------|------|------------|
| id | INT AUTO_INCREMENT | Primary Key |
| hasil_ujian_id | INT FK | Relasi ke hasil_ujian |
| soal_id | INT FK | Relasi ke tabel soal |
| jawaban | ENUM | 'a', 'b', 'c', 'd', atau NULL |
| is_benar | BOOLEAN | TRUE/FALSE |
| created_at | TIMESTAMP | Waktu pembuatan |

**Relasi:**
- `hasil_ujian_id` → `hasil_ujian.id` (ON DELETE CASCADE)
- `soal_id` → `soal.id` (ON DELETE CASCADE)

**Contoh Data:**
```
id: 1
hasil_ujian_id: 1
soal_id: 1
jawaban: a
is_benar: 1 (TRUE)

id: 2
hasil_ujian_id: 1
soal_id: 2
jawaban: c
is_benar: 0 (FALSE)
```

---

## 🔄 FLOW DATA

### 1. Siswa Mengerjakan Ujian
```
1. Siswa masuk nama → Cek/Buat di tabel siswa
2. Siswa klik mulai → Ambil soal dari tabel soal
3. Siswa jawab soal → Simpan di memory browser
4. Siswa selesai → INSERT ke hasil_ujian
5. Sistem hitung nilai → INSERT detail_jawaban
```

### 2. Admin Lihat Hasil
```
1. Admin buka hasil → SELECT hasil_ujian JOIN siswa JOIN ujian
2. Admin filter → WHERE kelas_id / ujian_id
3. Admin lihat detail → SELECT detail_jawaban JOIN soal
4. Admin download PDF → Generate dari detail_jawaban
```

### 3. Admin Reset Login Siswa
```
1. Admin klik reset → DELETE FROM hasil_ujian WHERE siswa_id = ?
2. Cascade delete → detail_jawaban otomatis terhapus
3. Siswa bisa ujian lagi → Data fresh
```

---

## 🔐 INDEXES & OPTIMASI

### Primary Keys (Otomatis di-index):
- Semua field `id` adalah PRIMARY KEY dengan AUTO_INCREMENT

### Foreign Keys (Otomatis di-index):
- ujian.kelas_id → kelas.id
- soal.ujian_id → ujian.id
- siswa.kelas_id → kelas.id
- hasil_ujian.siswa_id → siswa.id
- hasil_ujian.ujian_id → ujian.id
- detail_jawaban.hasil_ujian_id → hasil_ujian.id
- detail_jawaban.soal_id → soal.id

### Unique Constraints:
- admin.username
- siswa.nisn

---

## 💾 BACKUP & RESTORE

### Backup Database:
```sql
-- Via phpMyAdmin: Export → SQL → Go
-- Via Command Line:
mysqldump -u root -p ujian_online > backup.sql
```

### Restore Database:
```sql
-- Via phpMyAdmin: Import → pilih file → Go
-- Via Command Line:
mysql -u root -p ujian_online < backup.sql
```

---

## 🎯 QUERY BERGUNA

### Statistik Keseluruhan:
```sql
SELECT 
    (SELECT COUNT(*) FROM siswa WHERE status='aktif') as total_siswa,
    (SELECT COUNT(*) FROM ujian WHERE status='aktif') as total_ujian,
    (SELECT COUNT(*) FROM soal) as total_soal,
    (SELECT COUNT(*) FROM hasil_ujian WHERE status='selesai') as total_hasil,
    (SELECT AVG(nilai) FROM hasil_ujian WHERE status='selesai') as rata_rata
```

### Ranking Siswa per Ujian:
```sql
SELECT 
    hu.nama_siswa,
    hu.nilai,
    RANK() OVER (PARTITION BY hu.ujian_id ORDER BY hu.nilai DESC) as ranking
FROM hasil_ujian hu
WHERE ujian_id = 1 AND status = 'selesai'
ORDER BY ranking
```

### Analisis Soal Tersulit:
```sql
SELECT 
    s.pertanyaan,
    COUNT(dj.id) as total_dijawab,
    SUM(dj.is_benar) as total_benar,
    ROUND((SUM(dj.is_benar) / COUNT(dj.id)) * 100, 2) as persentase_benar
FROM soal s
LEFT JOIN detail_jawaban dj ON s.id = dj.soal_id
WHERE s.ujian_id = 1
GROUP BY s.id
ORDER BY persentase_benar ASC
```

---

**📚 Dokumentasi ini membantu memahami struktur database sistem ujian online.**
