<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance();

// Handle Reset Login
if (isset($_POST['reset_siswa'])) {
    $siswa_id = intval($_POST['siswa_id']);
    
    // Delete all results for this student
    $stmt = $db->prepare("DELETE FROM hasil_ujian WHERE siswa_id = ?");
    $stmt->bind_param("i", $siswa_id);
    
    if ($stmt->execute()) {
        setMessage('Login siswa berhasil direset! Semua hasil ujian telah dihapus.', 'success');
    } else {
        setMessage('Gagal mereset login siswa!', 'error');
    }
    redirect(ADMIN_URL . 'hasil.php');
}

// Handle Delete Result
if (isset($_POST['delete_result'])) {
    $hasil_id = intval($_POST['hasil_id']);
    
    $stmt = $db->prepare("DELETE FROM hasil_ujian WHERE id = ?");
    $stmt->bind_param("i", $hasil_id);
    
    if ($stmt->execute()) {
        setMessage('Hasil ujian berhasil dihapus!', 'success');
    } else {
        setMessage('Gagal menghapus hasil ujian!', 'error');
    }
    redirect(ADMIN_URL . 'hasil.php');
}

// Get Filters
$filter_kelas = isset($_GET['kelas']) ? intval($_GET['kelas']) : 0;
$filter_ujian = isset($_GET['ujian']) ? intval($_GET['ujian']) : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
$where = ["hu.status = 'selesai'"];
if ($filter_kelas > 0) $where[] = "k.id = $filter_kelas";
if ($filter_ujian > 0) $where[] = "u.id = $filter_ujian";
if (!empty($search)) $where[] = "(hu.nama_siswa LIKE '%$search%' OR s.nisn LIKE '%$search%')";

$where_clause = implode(' AND ', $where);

// Get Results
$hasil = $db->query("
    SELECT 
        hu.*,
        s.nisn,
        u.judul as ujian_judul,
        u.passing_grade,
        k.nama_kelas
    FROM hasil_ujian hu
    JOIN siswa s ON hu.siswa_id = s.id
    JOIN ujian u ON hu.ujian_id = u.id
    JOIN kelas k ON s.kelas_id = k.id
    WHERE $where_clause
    ORDER BY hu.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

// Get filter options
$all_kelas = $db->query("SELECT * FROM kelas ORDER BY tingkat")->fetch_all(MYSQLI_ASSOC);
$all_ujian = $db->query("SELECT * FROM ujian ORDER BY judul")->fetch_all(MYSQLI_ASSOC);

// Get Statistics
$total_hasil = count($hasil);
$rata_rata = 0;
$lulus = 0;
$tidak_lulus = 0;

foreach ($hasil as $h) {
    $rata_rata += $h['nilai'];
    if ($h['nilai'] >= $h['passing_grade']) {
        $lulus++;
    } else {
        $tidak_lulus++;
    }
}

if ($total_hasil > 0) {
    $rata_rata = round($rata_rata / $total_hasil, 2);
}

$message = getMessage();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Ujian - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <?php include 'sidebar.php'; ?>

    <div class="p-4 sm:ml-64">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">📊 Hasil Ujian</h1>
            <p class="text-gray-600">Lihat dan kelola hasil ujian siswa</p>
        </div>

        <?php if ($message): ?>
        <div class="mb-6 bg-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-100 border border-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-400 text-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-700 px-4 py-3 rounded-lg">
            <?php echo $message['message']; ?>
        </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-600 text-sm mb-1">Total Hasil</p>
                <p class="text-3xl font-bold text-blue-600"><?php echo $total_hasil; ?></p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-600 text-sm mb-1">Rata-rata</p>
                <p class="text-3xl font-bold text-purple-600"><?php echo $rata_rata; ?></p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-600 text-sm mb-1">Lulus</p>
                <p class="text-3xl font-bold text-green-600"><?php echo $lulus; ?></p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-600 text-sm mb-1">Tidak Lulus</p>
                <p class="text-3xl font-bold text-red-600"><?php echo $tidak_lulus; ?></p>
            </div>
        </div>

        <!-- Filters -->
        <form method="GET" class="bg-white rounded-xl shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kelas</label>
                    <select name="kelas" class="w-full px-4 py-2 border rounded-lg">
                        <option value="0">Semua Kelas</option>
                        <?php foreach ($all_kelas as $k): ?>
                        <option value="<?php echo $k['id']; ?>" <?php echo $filter_kelas == $k['id'] ? 'selected' : ''; ?>>
                            <?php echo $k['nama_kelas']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Ujian</label>
                    <select name="ujian" class="w-full px-4 py-2 border rounded-lg">
                        <option value="0">Semua Ujian</option>
                        <?php foreach ($all_ujian as $u): ?>
                        <option value="<?php echo $u['id']; ?>" <?php echo $filter_ujian == $u['id'] ? 'selected' : ''; ?>>
                            <?php echo $u['judul']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Cari Siswa</label>
                    <input type="text" name="search" value="<?php echo $search; ?>" placeholder="Nama atau NISN" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                        🔍 Filter
                    </button>
                </div>
            </div>
        </form>

        <!-- Results Table -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Siswa</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Ujian</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Kelas</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Benar</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Salah</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Nilai</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($hasil)): ?>
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                <p class="text-4xl mb-2">📭</p>
                                <p>Tidak ada hasil ujian</p>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($hasil as $index => $h): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo $index + 1; ?></td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-gray-800"><?php echo $h['nama_siswa']; ?></p>
                                    <p class="text-xs text-gray-500">NISN: <?php echo $h['nisn']; ?></p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-gray-800"><?php echo substr($h['ujian_judul'], 0, 40); ?></p>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                        <?php echo $h['nama_kelas']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-bold">
                                        <?php echo $h['jumlah_benar']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-bold">
                                        <?php echo $h['jumlah_salah']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-4 py-2 <?php echo $h['nilai'] >= $h['passing_grade'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?> rounded-lg text-lg font-bold">
                                        <?php echo $h['nilai']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?php echo formatTanggal($h['created_at']); ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button onclick="viewDetail(<?php echo $h['id']; ?>)" class="text-blue-600 hover:text-blue-800 mx-1" title="Lihat Detail">
                                        👁️
                                    </button>
                                    <a href="download-pdf.php?id=<?php echo $h['id']; ?>" target="_blank" class="text-green-600 hover:text-green-800 mx-1" title="Download PDF">
                                        📄
                                    </a>
                                    <button onclick="deleteResult(<?php echo $h['id']; ?>, '<?php echo $h['nama_siswa']; ?>')" class="text-red-600 hover:text-red-800 mx-1" title="Hapus">
                                        🗑️
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full p-8 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-start mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Detail Hasil Ujian</h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <div id="modalContent">
                <p class="text-center text-gray-500">Loading...</p>
            </div>
        </div>
    </div>

    <script>
        function viewDetail(id) {
            document.getElementById('detailModal').classList.remove('hidden');
            
            fetch('get-detail.php?id=' + id)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalContent').innerHTML = html;
                });
        }
        
        function closeModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }
        
        function deleteResult(id, nama) {
            if (confirm('Yakin ingin menghapus hasil ujian ' + nama + '?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="delete_result" value="1"><input type="hidden" name="hasil_id" value="' + id + '">';
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

</body>
</html>
