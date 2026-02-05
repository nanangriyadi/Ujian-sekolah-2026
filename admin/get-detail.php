<?php
require_once '../config.php';
requireAdmin();

$hasil_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$db = Database::getInstance();

// Get result data
$result = $db->query("
    SELECT 
        hu.*,
        s.nisn,
        s.id as siswa_id,
        u.judul as ujian_judul,
        u.passing_grade,
        k.nama_kelas
    FROM hasil_ujian hu
    JOIN siswa s ON hu.siswa_id = s.id
    JOIN ujian u ON hu.ujian_id = u.id
    JOIN kelas k ON s.kelas_id = k.id
    WHERE hu.id = $hasil_id
")->fetch_assoc();

if (!$result) {
    echo '<p class="text-red-600">Data tidak ditemukan</p>';
    exit;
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
?>

<div class="space-y-6">
    <!-- Student Info -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl p-6 text-white">
        <h3 class="text-2xl font-bold mb-4"><?php echo $result['nama_siswa']; ?></h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm opacity-90">NISN</p>
                <p class="font-semibold"><?php echo $result['nisn']; ?></p>
            </div>
            <div>
                <p class="text-sm opacity-90">Kelas</p>
                <p class="font-semibold"><?php echo $result['nama_kelas']; ?></p>
            </div>
            <div>
                <p class="text-sm opacity-90">Ujian</p>
                <p class="font-semibold"><?php echo $result['ujian_judul']; ?></p>
            </div>
            <div>
                <p class="text-sm opacity-90">Tanggal</p>
                <p class="font-semibold"><?php echo formatTanggal($result['created_at']); ?></p>
            </div>
        </div>
    </div>

    <!-- Score Summary -->
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
            <p class="text-sm text-gray-600 mb-1">Benar</p>
            <p class="text-3xl font-bold text-green-600"><?php echo $result['jumlah_benar']; ?></p>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-center">
            <p class="text-sm text-gray-600 mb-1">Salah</p>
            <p class="text-3xl font-bold text-red-600"><?php echo $result['jumlah_salah']; ?></p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
            <p class="text-sm text-gray-600 mb-1">Nilai</p>
            <p class="text-3xl font-bold text-blue-600"><?php echo $result['nilai']; ?></p>
        </div>
    </div>

    <!-- Status -->
    <div class="text-center">
        <span class="inline-block px-6 py-3 rounded-full text-lg font-bold <?php echo $result['nilai'] >= $result['passing_grade'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
            <?php echo $result['nilai'] >= $result['passing_grade'] ? '✓ LULUS' : '✗ TIDAK LULUS'; ?>
            (KKM: <?php echo $result['passing_grade']; ?>)
        </span>
    </div>

    <!-- Detail Answers -->
    <?php if (!empty($details)): ?>
    <div>
        <h4 class="font-bold text-gray-800 mb-4">Detail Jawaban:</h4>
        <div class="space-y-3 max-h-96 overflow-y-auto">
            <?php foreach ($details as $index => $detail): ?>
            <div class="border rounded-lg p-4 <?php echo $detail['is_benar'] ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'; ?>">
                <p class="font-semibold mb-2">
                    <?php echo $detail['is_benar'] ? '✓' : '✗'; ?> 
                    Soal <?php echo $index + 1; ?>: <?php echo $detail['pertanyaan']; ?>
                </p>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <div class="<?php echo $detail['jawaban_benar'] == 'a' ? 'font-bold text-green-700' : ''; ?>">
                        A. <?php echo $detail['pilihan_a']; ?>
                    </div>
                    <div class="<?php echo $detail['jawaban_benar'] == 'b' ? 'font-bold text-green-700' : ''; ?>">
                        B. <?php echo $detail['pilihan_b']; ?>
                    </div>
                    <div class="<?php echo $detail['jawaban_benar'] == 'c' ? 'font-bold text-green-700' : ''; ?>">
                        C. <?php echo $detail['pilihan_c']; ?>
                    </div>
                    <div class="<?php echo $detail['jawaban_benar'] == 'd' ? 'font-bold text-green-700' : ''; ?>">
                        D. <?php echo $detail['pilihan_d']; ?>
                    </div>
                </div>
                <?php if ($detail['jawaban']): ?>
                <p class="mt-2 text-sm">
                    <strong>Jawaban Anda:</strong> <?php echo strtoupper($detail['jawaban']); ?>
                    <strong class="ml-3">Jawaban Benar:</strong> <?php echo strtoupper($detail['jawaban_benar']); ?>
                </p>
                <?php else: ?>
                <p class="mt-2 text-sm text-gray-600"><em>Tidak dijawab</em></p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Actions -->
    <div class="border-t pt-4 flex gap-3">
        <a href="download-pdf.php?id=<?php echo $hasil_id; ?>" target="_blank" class="flex-1 bg-green-600 text-white text-center py-3 rounded-lg hover:bg-green-700 font-semibold">
            📄 Download PDF
        </a>
        <form method="POST" action="hasil.php" class="flex-1" onsubmit="return confirm('Yakin ingin reset login siswa ini? Semua hasil ujian akan terhapus!')">
            <input type="hidden" name="reset_siswa" value="1">
            <input type="hidden" name="siswa_id" value="<?php echo $result['siswa_id']; ?>">
            <button type="submit" class="w-full bg-orange-600 text-white py-3 rounded-lg hover:bg-orange-700 font-semibold">
                🔄 Reset Login Siswa
            </button>
        </form>
    </div>
</div>
