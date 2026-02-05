-- Database untuk Sistem Ujian Online
-- Nama Database: ujian_online

CREATE DATABASE IF NOT EXISTS ujian_online;
USE ujian_online;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kelas
CREATE TABLE IF NOT EXISTS kelas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL,
    tingkat INT NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Ujian/Paket Soal
CREATE TABLE IF NOT EXISTS ujian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    kelas_id INT NOT NULL,
    durasi INT NOT NULL COMMENT 'Durasi dalam menit',
    passing_grade INT DEFAULT 70,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE
);

-- Tabel Soal
CREATE TABLE IF NOT EXISTS soal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ujian_id INT NOT NULL,
    pertanyaan TEXT NOT NULL,
    pilihan_a TEXT NOT NULL,
    pilihan_b TEXT NOT NULL,
    pilihan_c TEXT NOT NULL,
    pilihan_d TEXT NOT NULL,
    jawaban_benar ENUM('a', 'b', 'c', 'd') NOT NULL,
    pembahasan TEXT,
    urutan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ujian_id) REFERENCES ujian(id) ON DELETE CASCADE
);

-- Tabel Siswa
CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    nisn VARCHAR(20) UNIQUE,
    kelas_id INT NOT NULL,
    email VARCHAR(100),
    password VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE
);

-- Tabel Hasil Ujian
CREATE TABLE IF NOT EXISTS hasil_ujian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    ujian_id INT NOT NULL,
    nama_siswa VARCHAR(100) NOT NULL,
    jumlah_benar INT DEFAULT 0,
    jumlah_salah INT DEFAULT 0,
    nilai INT DEFAULT 0,
    waktu_mulai DATETIME,
    waktu_selesai DATETIME,
    durasi_pengerjaan INT COMMENT 'Durasi dalam detik',
    status ENUM('sedang_mengerjakan', 'selesai') DEFAULT 'selesai',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (ujian_id) REFERENCES ujian(id) ON DELETE CASCADE
);

-- Tabel Detail Jawaban
CREATE TABLE IF NOT EXISTS detail_jawaban (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hasil_ujian_id INT NOT NULL,
    soal_id INT NOT NULL,
    jawaban ENUM('a', 'b', 'c', 'd'),
    is_benar BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hasil_ujian_id) REFERENCES hasil_ujian(id) ON DELETE CASCADE,
    FOREIGN KEY (soal_id) REFERENCES soal(id) ON DELETE CASCADE
);

-- Insert Data Default Admin
INSERT INTO admin (username, password, nama_lengkap, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@ujian.com');
-- Password: password

-- Insert Data Kelas
INSERT INTO kelas (nama_kelas, tingkat, deskripsi) VALUES
('Kelas 1', 1, 'Kelas 1 SD'),
('Kelas 2', 2, 'Kelas 2 SD'),
('Kelas 3', 3, 'Kelas 3 SD'),
('Kelas 4', 4, 'Kelas 4 SD'),
('Kelas 5', 5, 'Kelas 5 SD'),
('Kelas 6', 6, 'Kelas 6 SD');

-- Insert Data Ujian Sample
INSERT INTO ujian (judul, deskripsi, kelas_id, durasi, passing_grade) VALUES
('Ujian IPA - Bunyi & Pendengaran', 'Ujian tema bunyi dan pendengaran untuk kelas 4', 4, 30, 70);

-- Insert Data Soal Sample (dari kode sebelumnya)
INSERT INTO soal (ujian_id, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_benar, urutan) VALUES
(1, 'Bunyi dihasilkan oleh benda yang...', 'Bergetar', 'Diam', 'Berpindah', 'Panas', 'a', 1),
(1, 'Bunyi tidak dapat merambat melalui...', 'Padat', 'Ruang hampa', 'Air', 'Udara', 'b', 2),
(1, 'Indera pendengar manusia adalah...', 'Mata', 'Hidung', 'Telinga', 'Kulit', 'c', 3),
(1, 'Bunyi pantul yang terdengar jelas disebut...', 'Gaung', 'Nada', 'Gema', 'Irama', 'c', 4),
(1, 'Satuan bunyi adalah...', 'Meter', 'Desibel', 'Gram', 'Liter', 'b', 5),
(1, 'Bunyi merambat paling cepat melalui...', 'Udara', 'Air', 'Padat', 'Kosong', 'c', 6),
(1, 'Daun telinga berfungsi untuk...', 'Menangkap bunyi', 'Menyeimbangkan', 'Melihat', 'Bernafas', 'a', 7),
(1, 'Alat musik ditiup contohnya...', 'Gitar', 'Drum', 'Seruling', 'Piano', 'c', 8),
(1, 'Nada adalah bunyi yang...', 'Keras', 'Teratur', 'Lemah', 'Tidak jelas', 'b', 9),
(1, 'Hewan pendengar ultrasonik...', 'Ayam', 'Kelelawar', 'Ikan', 'Sapi', 'b', 10),
(1, 'Bagian telinga tengah adalah...', 'Gendang', 'Martil', 'Daun', 'Koklea', 'b', 11),
(1, 'Gema sering terjadi di...', 'Kelas', 'Lembah', 'Kamar', 'Dapur', 'b', 12),
(1, 'Peredam bunyi ada di...', 'Pasar', 'Studio musik', 'Jalan', 'Sawah', 'b', 13),
(1, 'Cara merawat telinga yang benar...', 'Benda tajam', 'Volume keras', 'Kapas halus', 'Air', 'c', 14),
(1, 'Bunyi berasal dari...', 'Cahaya', 'Getaran', 'Air', 'Bayangan', 'b', 15),
(1, 'Gendang telinga berfungsi...', 'Melihat', 'Menangkap getaran', 'Bernapas', 'Berjalan', 'b', 16),
(1, 'Nada tinggi frekuensinya...', 'Rendah', 'Cepat', 'Tinggi', 'Lambat', 'c', 17),
(1, 'Bunyi tidak merambat di...', 'Udara', 'Air', 'Padat', 'Hampa', 'd', 18),
(1, 'Telinga termasuk indera...', 'Peraba', 'Pendengar', 'Perasa', 'Pencium', 'b', 19),
(1, 'Getaran menghasilkan...', 'Cahaya', 'Bunyi', 'Bayangan', 'Panas', 'b', 20);

-- Insert Data Siswa Sample
INSERT INTO siswa (nama_lengkap, nisn, kelas_id, email, password) VALUES
('Budi Santoso', '1234567890', 4, 'budi@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Ani Wijaya', '1234567891', 4, 'ani@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Password: password
