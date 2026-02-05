<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance();

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $judul = trim($_POST['judul']);
        $deskripsi = trim($_POST['deskripsi']);
        $kelas_id = intval($_POST['kelas_id']);
        $durasi = intval($_POST['durasi']);
        $passing_grade = intval($_POST['passing_grade']);
        
        $stmt = $db->prepare("INSERT INTO ujian (judul, deskripsi, kelas_id, durasi, passing_grade) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiii", $judul, $deskripsi, $kelas_id, $durasi, $passing_grade);
        
        if ($stmt->execute()) {
            setMessage('Ujian berhasil ditambahkan!', 'success');
        } else {
            setMessage('Gagal menambahkan ujian!', 'error');
        }
        redirect(ADMIN_URL . 'ujian.php');
    }
    
    if ($action == 'edit') {
        $id = intval($_POST['id']);
        $judul = trim($_POST['judul']);
        $deskripsi = trim($_POST['deskripsi']);
        $kelas_id = intval($_POST['kelas_id']);
        $durasi = intval($_POST['durasi']);
        $passing_grade = intval($_POST['passing_grade']);
        $status = $_POST['status'];
        
        $stmt = $db->prepare("UPDATE ujian SET judul = ?, deskripsi = ?, kelas_id = ?, durasi = ?, passing_grade = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssiissi", $judul, $deskripsi, $kelas_id, $durasi, $passing_grade, $status, $id);
        
        if ($stmt->execute()) {
            setMessage('Ujian berhasil diupdate!', 'success');
        } else {
            setMessage('Gagal mengupdate ujian!', 'error');
        }
        redirect(ADMIN_URL . 'ujian.php');
    }
    
    if ($action == 'delete') {
        $id = intval($_POST['id']);
        
        $stmt = $db->prepare("DELETE FROM ujian WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            setMessage('Ujian berhasil dihapus!', 'success');
        } else {
            setMessage('Gagal menghapus ujian!', 'error');
        }
        redirect(ADMIN_URL . 'ujian.php');
    }
}

// Get all exams with class and question count
$ujian = $db->query("
    SELECT u.*, k.nama_kelas, COUNT(s.id) as jumlah_soal
    FROM ujian u
    JOIN kelas k ON u.kelas_id = k.id
    LEFT JOIN soal s ON u.id = s.ujian_id
    GROUP BY u.id
    ORDER BY u.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

// Get all classes
$kelas = $db->query("SELECT * FROM kelas ORDER BY tingkat")->fetch_all(MYSQLI_ASSOC);

$message = getMessage();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Ujian - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <?php include 'sidebar.php'; ?>

    <div class="p-4 sm:ml-64">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">📝 Kelola Ujian</h1>
            <p class="text-gray-600">Manajemen paket ujian</p>
        </div>

        <?php if ($message): ?>
        <div class="mb-6 bg-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-100 border border-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-400 text-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-700 px-4 py-3 rounded-lg">
            <?php echo $message['message']; ?>
        </div>
        <?php endif; ?>

        <div class="mb-6">
            <button onclick="openModal('addModal')" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-200 shadow-lg">
                ➕ Tambah Ujian
            </button>
        </div>

        <!-- Exams Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($ujian)): ?>
            <div class="col-span-full text-center py-12 text-gray-500">
                <p class="text-xl">📭</p>
                <p class="mt-2">Belum ada ujian</p>
            </div>
            <?php else: ?>
                <?php foreach ($ujian as $u): ?>
                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition duration-200">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2"><?php echo $u['judul']; ?></h3>
                            <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                <?php echo $u['nama_kelas']; ?>
                            </span>
                        </div>
                        <span class="<?php echo $u['status'] == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?> px-3 py-1 rounded-full text-xs font-semibold">
                            <?php echo ucfirst($u['status']); ?>
                        </span>
                    </div>
                    
                    <p class="text-sm text-gray-600 mb-4 line-clamp-2"><?php echo $u['deskripsi']; ?></p>
                    
                    <div class="grid grid-cols-3 gap-3 mb-4 text-center">
                        <div class="bg-purple-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-600">Soal</p>
                            <p class="text-lg font-bold text-purple-600"><?php echo $u['jumlah_soal']; ?></p>
                        </div>
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-600">Durasi</p>
                            <p class="text-lg font-bold text-blue-600"><?php echo $u['durasi']; ?> m</p>
                        </div>
                        <div class="bg-green-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-600">KKM</p>
                            <p class="text-lg font-bold text-green-600"><?php echo $u['passing_grade']; ?></p>
                        </div>
                    </div>
                    
                    <div class="flex gap-2">
                        <a href="soal.php?ujian_id=<?php echo $u['id']; ?>" class="flex-1 bg-purple-600 text-white text-center py-2 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            📄 Soal
                        </a>
                        <button onclick='editUjian(<?php echo json_encode($u); ?>)' class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition text-sm font-semibold">
                            ✏️ Edit
                        </button>
                        <button onclick="deleteUjian(<?php echo $u['id']; ?>, '<?php echo $u['judul']; ?>')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm">
                            🗑️
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 max-h-[90vh] overflow-y-auto">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Ujian Baru</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Judul Ujian</label>
                    <input type="text" name="judul" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Kelas</label>
                    <select name="kelas_id" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Kelas</option>
                        <?php foreach ($kelas as $k): ?>
                        <option value="<?php echo $k['id']; ?>"><?php echo $k['nama_kelas']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Durasi (menit)</label>
                        <input type="number" name="durasi" value="30" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nilai KKM</label>
                        <input type="number" name="passing_grade" value="70" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 font-semibold">
                        Simpan
                    </button>
                    <button type="button" onclick="closeModal('addModal')" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400 font-semibold">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 max-h-[90vh] overflow-y-auto">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Ujian</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Judul Ujian</label>
                    <input type="text" name="judul" id="edit_judul" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Kelas</label>
                    <select name="kelas_id" id="edit_kelas" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <?php foreach ($kelas as $k): ?>
                        <option value="<?php echo $k['id']; ?>"><?php echo $k['nama_kelas']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Durasi (menit)</label>
                        <input type="number" name="durasi" id="edit_durasi" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nilai KKM</label>
                        <input type="number" name="passing_grade" id="edit_passing" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Status</label>
                    <select name="status" id="edit_status" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 font-semibold">
                        Update
                    </button>
                    <button type="button" onclick="closeModal('editModal')" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400 font-semibold">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }
        
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
        
        function editUjian(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_judul').value = data.judul;
            document.getElementById('edit_deskripsi').value = data.deskripsi;
            document.getElementById('edit_kelas').value = data.kelas_id;
            document.getElementById('edit_durasi').value = data.durasi;
            document.getElementById('edit_passing').value = data.passing_grade;
            document.getElementById('edit_status').value = data.status;
            openModal('editModal');
        }
        
        function deleteUjian(id, judul) {
            if (confirm('Yakin ingin menghapus ujian "' + judul + '"? Semua soal akan ikut terhapus!')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="' + id + '">';
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

</body>
</html>
