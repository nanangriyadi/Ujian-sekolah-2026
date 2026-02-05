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
    $nisn = trim($_POST['nisn']);
    $nama = trim($_POST['nama']);
    $kelas_id = intval($_POST['kelas_id']);
    $ujian_id = intval($_POST['ujian_id']);
    
    // Validate input
    if (empty($nisn) || empty($nama)) {
        throw new Exception('NISN dan Nama harus diisi!');
    }
    
    if ($kelas_id == 0 || $ujian_id == 0) {
        throw new Exception('Data ujian tidak valid!');
    }
    
    // Check if student exists with matching NISN and Name
    $stmt = $db->prepare("
        SELECT s.*, k.nama_kelas 
        FROM siswa s 
        JOIN kelas k ON s.kelas_id = k.id
        WHERE s.nisn = ? 
        AND s.status = 'aktif'
        LIMIT 1
    ");
    $stmt->bind_param("s", $nisn);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        throw new Exception('NISN tidak terdaftar dalam sistem! Silakan hubungi administrator.');
    }
    
    $siswa = $result->fetch_assoc();
    
    // Validasi nama (case-insensitive, trim whitespace)
    $nama_db = strtolower(trim($siswa['nama_lengkap']));
    $nama_input = strtolower(trim($nama));
    
    if ($nama_db !== $nama_input) {
        throw new Exception('Nama tidak sesuai dengan NISN yang terdaftar! Pastikan nama Anda diisi dengan benar.');
    }
    
    // Check if student's class matches the exam's class
    if ($siswa['kelas_id'] != $kelas_id) {
        throw new Exception('Anda tidak dapat mengikuti ujian ini! Ujian ini khusus untuk ' . 
                          $siswa['nama_kelas'] . ', sedangkan Anda terdaftar di kelas yang berbeda.');
    }
    
    // Optional: Check if student has already taken this exam
    $check_taken = $db->prepare("
        SELECT id, nilai, created_at 
        FROM hasil_ujian 
        WHERE siswa_id = ? AND ujian_id = ? 
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    $check_taken->bind_param("ii", $siswa['id'], $ujian_id);
    $check_taken->execute();
    $taken_result = $check_taken->get_result();
    
    $already_taken = false;
    $previous_score = null;
    $previous_date = null;
    
    if ($taken_result->num_rows > 0) {
        $taken = $taken_result->fetch_assoc();
        $already_taken = true;
        $previous_score = $taken['nilai'];
        $previous_date = formatTanggal($taken['created_at']);
    }
    
    // Return success with student data
    echo json_encode([
        'success' => true,
        'message' => 'Validasi berhasil! Selamat mengerjakan ujian.',
        'siswa' => [
            'id' => $siswa['id'],
            'nisn' => $siswa['nisn'],
            'nama_lengkap' => $siswa['nama_lengkap'],
            'kelas_id' => $siswa['kelas_id'],
            'nama_kelas' => $siswa['nama_kelas']
        ],
        'already_taken' => $already_taken,
        'previous_score' => $previous_score,
        'previous_date' => $previous_date
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>