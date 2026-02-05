<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance();

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $nama = trim($_POST['nama_kelas']);
        $tingkat = intval($_POST['tingkat']);
        $deskripsi = trim($_POST['deskripsi']);
        
        $stmt = $db->prepare("INSERT INTO kelas (nama_kelas, tingkat, deskripsi) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $nama, $tingkat, $deskripsi);
        
        if ($stmt->execute()) {
            setMessage('Kelas berhasil ditambahkan!', 'success');
        } else {
            setMessage('Gagal menambahkan kelas!', 'error');
        }
        redirect(ADMIN_URL . 'kelas.php');
    }
    
    if ($action == 'edit') {
        $id = intval($_POST['id']);
        $nama = trim($_POST['nama_kelas']);
        $tingkat = intval($_POST['tingkat']);
        $deskripsi = trim($_POST['deskripsi']);
        
        $stmt = $db->prepare("UPDATE kelas SET nama_kelas = ?, tingkat = ?, deskripsi = ? WHERE id = ?");
        $stmt->bind_param("sisi", $nama, $tingkat, $deskripsi, $id);
        
        if ($stmt->execute()) {
            setMessage('Kelas berhasil diupdate!', 'success');
        } else {
            setMessage('Gagal mengupdate kelas!', 'error');
        }
        redirect(ADMIN_URL . 'kelas.php');
    }
    
    if ($action == 'delete') {
        $id = intval($_POST['id']);
        
        // Check if kelas has students or exams
        $check = $db->query("SELECT COUNT(*) as total FROM siswa WHERE kelas_id = $id")->fetch_assoc();
        if ($check['total'] > 0) {
            setMessage('Tidak dapat menghapus kelas yang masih memiliki siswa!', 'error');
            redirect(ADMIN_URL . 'kelas.php');
        }
        
        $stmt = $db->prepare("DELETE FROM kelas WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            setMessage('Kelas berhasil dihapus!', 'success');
        } else {
            setMessage('Gagal menghapus kelas!', 'error');
        }
        redirect(ADMIN_URL . 'kelas.php');
    }
}

// Get all classes with student count
$kelas = $db->query("
    SELECT k.*, COUNT(s.id) as jumlah_siswa
    FROM kelas k
    LEFT JOIN siswa s ON k.id = s.kelas_id
    GROUP BY k.id
    ORDER BY k.tingkat
")->fetch_all(MYSQLI_ASSOC);

$message = getMessage();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kelas - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <?php include 'sidebar.php'; ?>

    <div class="p-4 sm:ml-64">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">🏫 Kelola Kelas</h1>
            <p class="text-gray-600">Manajemen kelas dan tingkatan</p>
        </div>

        <?php if ($message): ?>
        <div class="mb-6 bg-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-100 border border-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-400 text-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-700 px-4 py-3 rounded-lg">
            <?php echo $message['message']; ?>
        </div>
        <?php endif; ?>

        <div class="mb-6">
            <button onclick="openModal('addModal')" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-200 shadow-lg">
                ➕ Tambah Kelas
            </button>
        </div>

        <!-- Classes Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($kelas as $k): ?>
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800"><?php echo $k['nama_kelas']; ?></h3>
                        <p class="text-sm text-gray-600">Tingkat <?php echo $k['tingkat']; ?></p>
                    </div>
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                        <?php echo $k['jumlah_siswa']; ?> siswa
                    </span>
                </div>
                
                <p class="text-sm text-gray-600 mb-4"><?php echo $k['deskripsi'] ?: 'Tidak ada deskripsi'; ?></p>
                
                <div class="flex gap-2">
                    <button onclick='editKelas(<?php echo json_encode($k); ?>)' class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition text-sm font-semibold">
                        ✏️ Edit
                    </button>
                    <?php if ($k['jumlah_siswa'] == 0): ?>
                    <button onclick="deleteKelas(<?php echo $k['id']; ?>, '<?php echo $k['nama_kelas']; ?>')" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm">
                        🗑️
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Kelas Baru</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Nama Kelas</label>
                    <input type="text" name="nama_kelas" placeholder="Contoh: Kelas 4A" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Tingkat</label>
                    <select name="tingkat" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Tingkat</option>
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                        <option value="<?php echo $i; ?>">Tingkat <?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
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
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Kelas</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Nama Kelas</label>
                    <input type="text" name="nama_kelas" id="edit_nama" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Tingkat</label>
                    <select name="tingkat" id="edit_tingkat" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                        <option value="<?php echo $i; ?>">Tingkat <?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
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
        
        function editKelas(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nama').value = data.nama_kelas;
            document.getElementById('edit_tingkat').value = data.tingkat;
            document.getElementById('edit_deskripsi').value = data.deskripsi || '';
            openModal('editModal');
        }
        
        function deleteKelas(id, nama) {
            if (confirm('Yakin ingin menghapus kelas "' + nama + '"?')) {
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
