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
    $nama_siswa = trim($_POST['nama_siswa']);
    $ujian_id = intval($_POST['ujian_id']);
    $kelas_id = intval($_POST['kelas_id']);
    $jumlah_benar = intval($_POST['jumlah_benar']);
    $jumlah_salah = intval($_POST['jumlah_salah']);
    $nilai = intval($_POST['nilai']);
    $durasi_pengerjaan = intval($_POST['durasi_pengerjaan']);
    $jawaban_json = $_POST['jawaban'];
    
    // Validate
    if (empty($nama_siswa) || $ujian_id == 0) {
        throw new Exception('Data tidak lengkap');
    }
    
    // Parse jawaban
    $jawaban = json_decode($jawaban_json, true);
    if (!is_array($jawaban)) {
        throw new Exception('Format jawaban tidak valid');
    }
    
    // Check if student exists, if not create one
    $check_siswa = $db->query("SELECT id FROM siswa WHERE nama_lengkap = '" . $db->escape($nama_siswa) . "' AND kelas_id = $kelas_id LIMIT 1");
    
    if ($check_siswa->num_rows > 0) {
        $siswa_id = $check_siswa->fetch_assoc()['id'];
    } else {
        // Create new student with auto-generated NISN
        $nisn = 'AUTO' . time() . rand(100, 999);
        $password = password_hash('password', PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO siswa (nama_lengkap, nisn, kelas_id, password, status) VALUES (?, ?, ?, ?, 'aktif')");
        $stmt->bind_param("ssis", $nama_siswa, $nisn, $kelas_id, $password);
        
        if (!$stmt->execute()) {
            throw new Exception('Gagal membuat data siswa');
        }
        
        $siswa_id = $db->lastInsertId();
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
        throw new Exception('Gagal menyimpan hasil ujian');
    }
    
    $hasil_ujian_id = $db->lastInsertId();
    
    // Insert detail jawaban
    $stmt_detail = $db->prepare("
        INSERT INTO detail_jawaban (hasil_ujian_id, soal_id, jawaban, is_benar) 
        VALUES (?, ?, ?, ?)
    ");
    
    foreach ($jawaban as $j) {
        $soal_id = intval($j['soal_id']);
        $jawaban_siswa = $j['jawaban'];
        $is_benar = intval($j['is_benar']);
        
        $stmt_detail->bind_param("iisi", $hasil_ujian_id, $soal_id, $jawaban_siswa, $is_benar);
        $stmt_detail->execute();
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Hasil ujian berhasil disimpan',
        'hasil_id' => $hasil_ujian_id
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
}
?>
