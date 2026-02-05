<?php
require_once '../config.php';
requireAdmin();

$hasil_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($hasil_id == 0) {
    die('ID hasil ujian tidak valid');
}

$db = Database::getInstance();

// Get result data
$result = $db->query("
    SELECT 
        hu.*,
        s.nisn,
        u.judul as ujian_judul,
        u.passing_grade,
        u.durasi,
        k.nama_kelas
    FROM hasil_ujian hu
    JOIN siswa s ON hu.siswa_id = s.id
    JOIN ujian u ON hu.ujian_id = u.id
    JOIN kelas k ON s.kelas_id = k.id
    WHERE hu.id = $hasil_id
")->fetch_assoc();

if (!$result) {
    die('Data tidak ditemukan');
}

// Get detail answers
$details = $db->query("
    SELECT 
        dj.*,
        s.pertanyaan,
        s.pilihan_a,
        s.pilihan_b,
        s.pilihan_c,
        s.pilihan_d,
        s.jawaban_benar
    FROM detail_jawaban dj
    JOIN soal s ON dj.soal_id = s.id
    WHERE dj.hasil_ujian_id = $hasil_id
    ORDER BY s.urutan
")->fetch_all(MYSQLI_ASSOC);

// Set headers untuk download
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hasil Ujian - <?php echo $result['nama_siswa']; ?></title>
    <style>
        @page { margin: 2cm; }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #2563eb;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info-table {
            width: 100%;
            margin-bottom: 30px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .info-table td:first-child {
            background-color: #f3f4f6;
            font-weight: bold;
            width: 30%;
        }
        .score-box {
            background: #dbeafe;
            border: 2px solid #2563eb;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin: 30px 0;
        }
        .score-box h2 {
            margin: 0;
            color: #1e40af;
            font-size: 48px;
        }
        .score-box p {
            margin: 10px 0 0 0;
            color: #666;
        }
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin-top: 10px;
        }
        .status.lulus {
            background: #d1fae5;
            color: #065f46;
        }
        .status.tidak-lulus {
            background: #fee2e2;
            color: #991b1b;
        }
        .detail-section {
            margin-top: 40px;
        }
        .detail-section h3 {
            background: #f3f4f6;
            padding: 10px;
            border-left: 4px solid #2563eb;
        }
        .question {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            page-break-inside: avoid;
        }
        .question-header {
            font-weight: bold;
            margin-bottom: 10px;
            color: #1f2937;
        }
        .answer-option {
            padding: 8px;
            margin: 5px 0;
            border-radius: 5px;
        }
        .answer-option.correct {
            background: #d1fae5;
            border-left: 3px solid #059669;
        }
        .answer-option.wrong {
            background: #fee2e2;
            border-left: 3px solid #dc2626;
        }
        .answer-option.normal {
            background: #f9fafb;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            border-top: 2px solid #e5e7eb;
            padding-top: 20px;
            color: #6b7280;
            font-size: 10px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Print Button -->
    <div class="no-print" style="text-align: center; margin: 20px;">
        <button onclick="window.print()" style="background: #2563eb; color: white; padding: 12px 30px; border: none; border-radius: 8px; font-size: 16px; cursor: pointer;">
            🖨️ Cetak / Simpan PDF
        </button>
    </div>

    <!-- Header -->
    <div class="header">
        <h1>📋 HASIL UJIAN</h1>
        <p>Sistem Ujian Online</p>
        <p style="font-size: 14px; margin-top: 10px;"><strong><?php echo $result['ujian_judul']; ?></strong></p>
    </div>

    <!-- Student Info -->
    <table class="info-table">
        <tr>
            <td>Nama Siswa</td>
            <td><?php echo $result['nama_siswa']; ?></td>
        </tr>
        <tr>
            <td>NISN</td>
            <td><?php echo $result['nisn']; ?></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td><?php echo $result['nama_kelas']; ?></td>
        </tr>
        <tr>
            <td>Tanggal Ujian</td>
            <td><?php echo formatTanggal($result['created_at']); ?></td>
        </tr>
        <tr>
            <td>Durasi Pengerjaan</td>
            <td><?php echo round($result['durasi_pengerjaan'] / 60); ?> menit dari <?php echo $result['durasi']; ?> menit</td>
        </tr>
    </table>

    <!-- Score -->
    <div class="score-box">
        <h2><?php echo $result['nilai']; ?></h2>
        <p>
            <strong>Jawaban Benar:</strong> <?php echo $result['jumlah_benar']; ?> | 
            <strong>Jawaban Salah:</strong> <?php echo $result['jumlah_salah']; ?>
        </p>
        <div class="status <?php echo $result['nilai'] >= $result['passing_grade'] ? 'lulus' : 'tidak-lulus'; ?>">
            <?php echo $result['nilai'] >= $result['passing_grade'] ? '✓ LULUS' : '✗ TIDAK LULUS'; ?>
            (KKM: <?php echo $result['passing_grade']; ?>)
        </div>
    </div>

    <!-- Detail Answers -->
    <?php if (!empty($details)): ?>
    <div class="detail-section">
        <h3>📝 Detail Jawaban</h3>
        <?php foreach ($details as $index => $detail): ?>
        <div class="question">
            <div class="question-header">
                Soal <?php echo $index + 1; ?>: <?php echo $detail['pertanyaan']; ?>
            </div>
            
            <?php
            $choices = ['a', 'b', 'c', 'd'];
            foreach ($choices as $choice):
                $is_correct = ($choice == $detail['jawaban_benar']);
                $is_selected = ($choice == $detail['jawaban']);
                $class = 'normal';
                
                if ($is_correct) {
                    $class = 'correct';
                } elseif ($is_selected && !$is_correct) {
                    $class = 'wrong';
                }
            ?>
            <div class="answer-option <?php echo $class; ?>">
                <?php echo strtoupper($choice); ?>. <?php echo $detail['pilihan_' . $choice]; ?>
                <?php if ($is_correct): ?> <strong>✓ Jawaban Benar</strong><?php endif; ?>
                <?php if ($is_selected && !$is_correct): ?> <strong>✗ Jawaban Anda</strong><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak pada: <?php echo date('d/m/Y H:i:s'); ?></p>
        <p>© <?php echo date('Y'); ?> Sistem Ujian Online - Semua Hak Dilindungi</p>
    </div>
</body>
</html>
