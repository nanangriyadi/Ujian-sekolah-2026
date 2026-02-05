<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance();

// Get Statistics
$stats = [];

// Total Siswa
$result = $db->query("SELECT COUNT(*) as total FROM siswa WHERE status = 'aktif'");
$stats['total_siswa'] = $result->fetch_assoc()['total'];

// Total Ujian
$result = $db->query("SELECT COUNT(*) as total FROM ujian WHERE status = 'aktif'");
$stats['total_ujian'] = $result->fetch_assoc()['total'];

// Total Soal
$result = $db->query("SELECT COUNT(*) as total FROM soal");
$stats['total_soal'] = $result->fetch_assoc()['total'];

// Total Hasil Ujian
$result = $db->query("SELECT COUNT(*) as total FROM hasil_ujian WHERE status = 'selesai'");
$stats['total_hasil'] = $result->fetch_assoc()['total'];

// Recent Results (10 terbaru)
$recent_results = $db->query("
    SELECT 
        hu.id,
        hu.nama_siswa,
        hu.nilai,
        u.judul as ujian_judul,
        k.nama_kelas,
        hu.created_at
    FROM hasil_ujian hu
    JOIN ujian u ON hu.ujian_id = u.id
    JOIN siswa s ON hu.siswa_id = s.id
    JOIN kelas k ON s.kelas_id = k.id
    WHERE hu.status = 'selesai'
    ORDER BY hu.created_at DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

// Nilai Rata-rata per Kelas
$avg_by_class = $db->query("
    SELECT 
        k.nama_kelas,
        ROUND(AVG(hu.nilai), 2) as rata_rata,
        COUNT(hu.id) as jumlah_ujian
    FROM kelas k
    LEFT JOIN siswa s ON k.id = s.kelas_id
    LEFT JOIN hasil_ujian hu ON s.id = hu.siswa_id AND hu.status = 'selesai'
    GROUP BY k.id, k.nama_kelas
    ORDER BY k.tingkat
")->fetch_all(MYSQLI_ASSOC);

$message = getMessage();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #e0f2fe 0%, #fef9c3 100%);
        }
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="antialiased">

    <?php include 'sidebar.php'; ?>

    <div class="p-4 sm:ml-64">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">📊 Dashboard</h1>
            <p class="text-gray-600">Selamat datang, <?php echo $_SESSION['admin_nama']; ?>!</p>
        </div>

        <!-- Alert Message -->
        <?php if ($message): ?>
        <div class="mb-6 bg-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-100 border border-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-400 text-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-700 px-4 py-3 rounded-lg">
            <?php echo $message['message']; ?>
        </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Siswa -->
            <div class="stat-card bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Siswa</p>
                        <h3 class="text-4xl font-bold mt-2"><?php echo $stats['total_siswa']; ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-xl">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-blue-100 text-xs">Siswa aktif terdaftar</p>
            </div>

            <!-- Total Ujian -->
            <div class="stat-card bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Total Ujian</p>
                        <h3 class="text-4xl font-bold mt-2"><?php echo $stats['total_ujian']; ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-xl">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <p class="text-purple-100 text-xs">Paket ujian aktif</p>
            </div>

            <!-- Total Soal -->
            <div class="stat-card bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-green-100 text-sm font-medium">Total Soal</p>
                        <h3 class="text-4xl font-bold mt-2"><?php echo $stats['total_soal']; ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-xl">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <p class="text-green-100 text-xs">Bank soal tersedia</p>
            </div>

            <!-- Total Hasil -->
            <div class="stat-card bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-orange-100 text-sm font-medium">Ujian Selesai</p>
                        <h3 class="text-4xl font-bold mt-2"><?php echo $stats['total_hasil']; ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-xl">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <p class="text-orange-100 text-xs">Hasil ujian tercatat</p>
            </div>
        </div>

        <!-- Recent Results & Class Average -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Results -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <span class="mr-2">📝</span> Hasil Ujian Terbaru
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-3 px-2 text-sm font-semibold text-gray-600">Siswa</th>
                                <th class="text-left py-3 px-2 text-sm font-semibold text-gray-600">Ujian</th>
                                <th class="text-center py-3 px-2 text-sm font-semibold text-gray-600">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_results)): ?>
                            <tr>
                                <td colspan="3" class="text-center py-8 text-gray-500">Belum ada hasil ujian</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($recent_results as $result): ?>
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-2">
                                        <div>
                                            <p class="text-sm font-medium text-gray-800"><?php echo $result['nama_siswa']; ?></p>
                                            <p class="text-xs text-gray-500"><?php echo $result['nama_kelas']; ?></p>
                                        </div>
                                    </td>
                                    <td class="py-3 px-2">
                                        <p class="text-sm text-gray-600"><?php echo substr($result['ujian_judul'], 0, 30); ?>...</p>
                                    </td>
                                    <td class="py-3 px-2 text-center">
                                        <span class="inline-block px-3 py-1 rounded-full text-sm font-bold <?php echo $result['nilai'] >= 70 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                            <?php echo $result['nilai']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Class Average -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <span class="mr-2">📊</span> Rata-rata Nilai per Kelas
                </h2>
                <div class="space-y-4">
                    <?php if (empty($avg_by_class)): ?>
                    <p class="text-center text-gray-500 py-8">Belum ada data</p>
                    <?php else: ?>
                        <?php foreach ($avg_by_class as $class): ?>
                        <div class="border-b pb-3">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-semibold text-gray-700"><?php echo $class['nama_kelas']; ?></span>
                                <span class="text-2xl font-bold text-blue-600">
                                    <?php echo $class['rata_rata'] ? number_format($class['rata_rata'], 1) : '-'; ?>
                                </span>
                            </div>
                            <?php if ($class['rata_rata']): ?>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full transition-all duration-500" 
                                     style="width: <?php echo $class['rata_rata']; ?>%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1"><?php echo $class['jumlah_ujian']; ?> ujian dikerjakan</p>
                            <?php else: ?>
                            <p class="text-xs text-gray-500">Belum ada ujian dikerjakan</p>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
