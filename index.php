<?php
require_once 'config.php';

// Simple student authentication (by name only, as in original code)
// In production, should use proper login system

$db = Database::getInstance();

// Get all active exams grouped by class
$ujian_list = $db->query("
    SELECT u.*, k.nama_kelas, k.tingkat, COUNT(s.id) as jumlah_soal
    FROM ujian u
    JOIN kelas k ON u.kelas_id = k.id
    LEFT JOIN soal s ON u.id = s.ujian_id
    WHERE u.status = 'aktif'
    GROUP BY u.id
    ORDER BY k.tingkat, u.judul
")->fetch_all(MYSQLI_ASSOC);

// Group by class
$ujian_by_kelas = [];
foreach ($ujian_list as $ujian) {
    $kelas_id = $ujian['kelas_id'];
    if (!isset($ujian_by_kelas[$kelas_id])) {
        $ujian_by_kelas[$kelas_id] = [
            'nama_kelas' => $ujian['nama_kelas'],
            'tingkat' => $ujian['tingkat'],
            'ujian' => []
        ];
    }
    $ujian_by_kelas[$kelas_id]['ujian'][] = $ujian;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT SLBN Badegan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #e0f2fe 0%, #fef9c3 100%);
        }
        .card-ujian {
            transition: all 0.3s ease;
        }
        .card-ujian:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="min-h-screen">

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-6 shadow-lg">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mr-4">
                        <span class="text-4xl">📚</span>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold">Sistem Ujian Online SLBN Badegan</h1>
                        <p class="text-blue-100">Selamat datang! Pilih ujian yang sesuai dengan kelas Anda</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto p-6">
        
        <!-- Info Banner -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <div class="flex items-start">
                <span class="text-4xl mr-4">ℹ️</span>
                <div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Petunjuk Mengerjakan Ujian</h2>
                    <ul class="text-gray-600 space-y-1">
                        <li>✓ Pastikan koneksi internet Anda stabil</li>
                        <li>✓ Pilih ujian sesuai dengan kelas Anda</li>
                        <li>✓ Masukkan nama lengkap dengan benar</li>
                        <li>✓ Ujian akan otomatis masuk mode layar penuh</li>
                        <li>✓ Kerjakan semua soal sebelum waktu habis</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Exams by Class -->
        <?php if (empty($ujian_by_kelas)): ?>
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <p class="text-4xl mb-4">📭</p>
            <p class="text-xl text-gray-600">Belum ada ujian yang tersedia</p>
        </div>
        <?php else: ?>
            <?php foreach ($ujian_by_kelas as $kelas): ?>
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                    <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-lg mr-3">
                        <?php echo $kelas['nama_kelas']; ?>
                    </span>
                    <span class="text-gray-500 text-lg">(<?php echo count($kelas['ujian']); ?> ujian tersedia)</span>
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($kelas['ujian'] as $ujian): ?>
                    <div class="card-ujian bg-white rounded-2xl shadow-lg p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-white text-2xl">
                                📝
                            </div>
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                Aktif
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-bold text-gray-800 mb-2"><?php echo $ujian['judul']; ?></h3>
                        <p class="text-sm text-gray-600 mb-4"><?php echo $ujian['deskripsi']; ?></p>
                        
                        <div class="grid grid-cols-3 gap-2 mb-4 text-center">
                            <div class="bg-purple-50 p-2 rounded-lg">
                                <p class="text-xs text-gray-600">Soal</p>
                                <p class="text-lg font-bold text-purple-600"><?php echo $ujian['jumlah_soal']; ?></p>
                            </div>
                            <div class="bg-blue-50 p-2 rounded-lg">
                                <p class="text-xs text-gray-600">Durasi</p>
                                <p class="text-lg font-bold text-blue-600"><?php echo $ujian['durasi']; ?>'</p>
                            </div>
                            <div class="bg-green-50 p-2 rounded-lg">
                                <p class="text-xs text-gray-600">KKM</p>
                                <p class="text-lg font-bold text-green-600"><?php echo $ujian['passing_grade']; ?></p>
                            </div>
                        </div>
                        
                        <a href="ujian.php?id=<?php echo $ujian['id']; ?>" 
                           class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white text-center py-3 rounded-xl font-bold transition duration-200 shadow-lg">
                            Mulai Ujian →
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Footer -->
        <div class="mt-12 text-center text-gray-600">
            <p class="mb-2">© <?php echo date('Y'); ?> Sistem Ujian Online</p>
            <p class="text-sm">Jika mengalami kendala, hubungi administrator</p>
        </div>
    </div>

</body>
</html>
