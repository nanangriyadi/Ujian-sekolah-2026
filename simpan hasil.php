<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$db = Database::getInstance();

try {
    // Get POST data
    $siswa_id = intval($_POST['siswa_id']);
    $nama_siswa = trim($_POST['nama_siswa']);
    $nisn = trim($_POST['nisn']);
    $ujian_id = intval($_POST['ujian_id']);
    $kelas_id = intval($_POST['kelas_id']);
    $jumlah_benar = intval($_POST['jumlah_benar']);
    $jumlah_salah = intval($_POST['jumlah_salah']);
    $nilai = intval($_POST['nilai']);
    $durasi_pengerjaan = intval($_POST['durasi_pengerjaan']);
    $jawaban_json = $_POST['jawaban'];
    
    // Validate
    if ($siswa_id == 0 || empty($nama_siswa) || $ujian_id == 0) {
        throw new Exception('Data tidak lengkap');
    }
    
    // Parse jawaban
    $jawaban = json_decode($jawaban_json, true);
    if (!is_array($jawaban)) {
        throw new Exception('Format jawaban tidak valid');
    }
    
    // Verify student exists
    $check_siswa = $db->query("SELECT id FROM siswa WHERE id = $siswa_id LIMIT 1");
    if ($check_siswa->num_rows == 0) {
        throw new Exception('Data siswa tidak ditemukan');
    }
    
    // Insert hasil ujian
    $waktu_mulai = date('Y-m-d H:i:s', time() - $durasi_pengerjaan);
    $waktu_selesai = date('Y-m-d H:i:s');
    
    $stmt = $db->prepare("
        INSERT INTO hasil_ujian 
        (siswa_id, ujian_id, nama_siswa, jumlah_benar, jumlah_salah, nilai, waktu_mulai, waktu_selesai, durasi_pengerjaan, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'selesai')
    ");
    
    $stmt->bind_param("iisiisssi", 
        $siswa_id, 
        $ujian_id, 
        $nama_siswa, 
        $jumlah_benar, 
        $jumlah_salah, 
        $nilai, 
        $waktu_mulai, 
        $waktu_selesai, 
        $durasi_pengerjaan
    );
    
    if (!$stmt->execute()) {
        throw new Exception('Gagal menyimpan hasil ujian: ' . $stmt->error);
    }
    
    $hasil_ujian_id = $db->lastInsertId();
    
    // Insert detail jawaban
    $stmt_detail = $db->prepare("
        INSERT INTO detail_jawaban (hasil_ujian_id, soal_id, jawaban, is_benar) 
        VALUES (?, ?, ?, ?)
    ");
    
    foreach ($jawaban as $j) {
        $soal_id = intval($j['soal_id']);
        $jawaban_siswa = isset($j['jawaban']) ? $j['jawaban'] : null;
        $is_benar = intval($j['is_benar']);
        
        $stmt_detail->bind_param("iisi", $hasil_ujian_id, $soal_id, $jawaban_siswa, $is_benar);
        
        if (!$stmt_detail->execute()) {
            throw new Exception('Gagal menyimpan detail jawaban: ' . $stmt_detail->error);
        }
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Hasil ujian berhasil disimpan',
        'hasil_id' => $hasil_ujian_id,
        'siswa_id' => $siswa_id,
        'nilai' => $nilai
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
}
?>