<?php
require_once '../config.php';
requireAdmin();

$db = Database::getInstance();

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $nama = trim($_POST['nama_lengkap']);
        $nisn = trim($_POST['nisn']);
        $kelas_id = intval($_POST['kelas_id']);
        $email = trim($_POST['email']);
        $password = password_hash('password', PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO siswa (nama_lengkap, nisn, kelas_id, email, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $nama, $nisn, $kelas_id, $email, $password);
        
        if ($stmt->execute()) {
            setMessage('Siswa berhasil ditambahkan!', 'success');
        } else {
            setMessage('Gagal menambahkan siswa!', 'error');
        }
        redirect(ADMIN_URL . 'siswa.php');
    }
    
    if ($action == 'edit') {
        $id = intval($_POST['id']);
        $nama = trim($_POST['nama_lengkap']);
        $nisn = trim($_POST['nisn']);
        $kelas_id = intval($_POST['kelas_id']);
        $email = trim($_POST['email']);
        $status = $_POST['status'];
        
        $stmt = $db->prepare("UPDATE siswa SET nama_lengkap = ?, nisn = ?, kelas_id = ?, email = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssissi", $nama, $nisn, $kelas_id, $email, $status, $id);
        
        if ($stmt->execute()) {
            setMessage('Siswa berhasil diupdate!', 'success');
        } else {
            setMessage('Gagal mengupdate siswa!', 'error');
        }
        redirect(ADMIN_URL . 'siswa.php');
    }
    
    if ($action == 'delete') {
        $id = intval($_POST['id']);
        
        $stmt = $db->prepare("DELETE FROM siswa WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            setMessage('Siswa berhasil dihapus!', 'success');
        } else {
            setMessage('Gagal menghapus siswa!', 'error');
        }
        redirect(ADMIN_URL . 'siswa.php');
    }
    
    if ($action == 'reset_password') {
        $id = intval($_POST['id']);
        $new_password = password_hash('password', PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("UPDATE siswa SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $new_password, $id);
        
        if ($stmt->execute()) {
            setMessage('Password berhasil direset ke "password"!', 'success');
        } else {
            setMessage('Gagal mereset password!', 'error');
        }
        redirect(ADMIN_URL . 'siswa.php');
    }
}

// Get all students with class info
$siswa = $db->query("
    SELECT s.*, k.nama_kelas 
    FROM siswa s 
    JOIN kelas k ON s.kelas_id = k.id 
    ORDER BY s.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

// Get all classes for dropdown
$kelas = $db->query("SELECT * FROM kelas ORDER BY tingkat")->fetch_all(MYSQLI_ASSOC);

$message = getMessage();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Siswa - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <?php include 'sidebar.php'; ?>

    <div class="p-4 sm:ml-64">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">👨‍🎓 Kelola Siswa</h1>
            <p class="text-gray-600">Manajemen data siswa</p>
        </div>

        <?php if ($message): ?>
        <div class="mb-6 bg-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-100 border border-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-400 text-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-700 px-4 py-3 rounded-lg">
            <?php echo $message['message']; ?>
        </div>
        <?php endif; ?>

        <!-- Add Button -->
        <div class="mb-6">
            <button onclick="openModal('addModal')" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-200 shadow-lg">
                ➕ Tambah Siswa
            </button>
        </div>

        <!-- Students Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Nama</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">NISN</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Kelas</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($siswa)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada data siswa</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($siswa as $index => $s): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo $index + 1; ?></td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-gray-800"><?php echo $s['nama_lengkap']; ?></p>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo $s['nisn']; ?></td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                        <?php echo $s['nama_kelas']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo $s['email']; ?></td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 <?php echo $s['status'] == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?> rounded-full text-xs font-semibold">
                                        <?php echo ucfirst($s['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button onclick='editSiswa(<?php echo json_encode($s); ?>)' class="text-blue-600 hover:text-blue-800 mx-1" title="Edit">
                                        ✏️
                                    </button>
                                    <button onclick="resetPassword(<?php echo $s['id']; ?>, '<?php echo $s['nama_lengkap']; ?>')" class="text-orange-600 hover:text-orange-800 mx-1" title="Reset Password">
                                        🔑
                                    </button>
                                    <button onclick="deleteSiswa(<?php echo $s['id']; ?>, '<?php echo $s['nama_lengkap']; ?>')" class="text-red-600 hover:text-red-800 mx-1" title="Hapus">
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

    <!-- Add Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 max-h-[90vh] overflow-y-auto">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Siswa Baru</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">NISN</label>
                    <input type="text" name="nisn" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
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
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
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
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Siswa</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="edit_nama" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">NISN</label>
                    <input type="text" name="nisn" id="edit_nisn" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Kelas</label>
                    <select name="kelas_id" id="edit_kelas" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <?php foreach ($kelas as $k): ?>
                        <option value="<?php echo $k['id']; ?>"><?php echo $k['nama_kelas']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" name="email" id="edit_email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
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
        
        function editSiswa(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nama').value = data.nama_lengkap;
            document.getElementById('edit_nisn').value = data.nisn;
            document.getElementById('edit_kelas').value = data.kelas_id;
            document.getElementById('edit_email').value = data.email;
            document.getElementById('edit_status').value = data.status;
            openModal('editModal');
        }
        
        function deleteSiswa(id, nama) {
            if (confirm('Yakin ingin menghapus siswa "' + nama + '"? Data hasil ujian juga akan terhapus!')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="' + id + '">';
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function resetPassword(id, nama) {
            if (confirm('Reset password "' + nama + '" ke "password"?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="action" value="reset_password"><input type="hidden" name="id" value="' + id + '">';
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

</body>
</html>
