<?php
require_once '../config.php';
require_once '../ImageUploader.php';
requireAdmin();

$db = Database::getInstance();
$uploader = new ImageUploader('uploads/');

// Get ujian_id from URL or POST
$ujian_id = isset($_GET['ujian_id']) ? intval($_GET['ujian_id']) : (isset($_POST['ujian_id']) ? intval($_POST['ujian_id']) : 0);

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $ujian_id = intval($_POST['ujian_id']);
        $pertanyaan = trim($_POST['pertanyaan']);
        $pilihan_a = trim($_POST['pilihan_a']);
        $pilihan_b = trim($_POST['pilihan_b']);
        $pilihan_c = trim($_POST['pilihan_c']);
        $pilihan_d = trim($_POST['pilihan_d']);
        $jawaban = $_POST['jawaban_benar'];
        $pembahasan = trim($_POST['pembahasan']);
        $gambar_caption = trim($_POST['gambar_caption']);
        
        // Handle image upload
        $gambar_filename = null;
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == UPLOAD_ERR_OK) {
            $upload_result = $uploader->upload($_FILES['gambar'], 'soal');
            if ($upload_result['success']) {
                $gambar_filename = $upload_result['filename'];
                // Resize untuk optimasi
                $uploader->resize($upload_result['path'], 800, 600);
            } else {
                setMessage('Gambar gagal diupload: ' . $upload_result['message'], 'error');
            }
        }
        
        // Get max urutan
        $result = $db->query("SELECT COALESCE(MAX(urutan), 0) + 1 as next_urutan FROM soal WHERE ujian_id = $ujian_id");
        $urutan = $result->fetch_assoc()['next_urutan'];
        
        $stmt = $db->prepare("INSERT INTO soal (ujian_id, pertanyaan, gambar, gambar_caption, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_benar, pembahasan, urutan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssssssi", $ujian_id, $pertanyaan, $gambar_filename, $gambar_caption, $pilihan_a, $pilihan_b, $pilihan_c, $pilihan_d, $jawaban, $pembahasan, $urutan);
        
        if ($stmt->execute()) {
            setMessage('Soal berhasil ditambahkan!', 'success');
        } else {
            setMessage('Gagal menambahkan soal!', 'error');
        }
        redirect(ADMIN_URL . 'soal.php?ujian_id=' . $ujian_id);
    }
    
    if ($action == 'edit') {
        $id = intval($_POST['id']);
        $pertanyaan = trim($_POST['pertanyaan']);
        $pilihan_a = trim($_POST['pilihan_a']);
        $pilihan_b = trim($_POST['pilihan_b']);
        $pilihan_c = trim($_POST['pilihan_c']);
        $pilihan_d = trim($_POST['pilihan_d']);
        $jawaban = $_POST['jawaban_benar'];
        $pembahasan = trim($_POST['pembahasan']);
        $gambar_caption = trim($_POST['gambar_caption']);
        
        // Get existing data
        $existing = $db->query("SELECT gambar FROM soal WHERE id = $id")->fetch_assoc();
        $gambar_filename = $existing['gambar'];
        
        // Handle image upload (if new image)
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == UPLOAD_ERR_OK) {
            // Delete old image
            if ($gambar_filename) {
                $uploader->delete($gambar_filename, 'soal');
            }
            
            $upload_result = $uploader->upload($_FILES['gambar'], 'soal');
            if ($upload_result['success']) {
                $gambar_filename = $upload_result['filename'];
                $uploader->resize($upload_result['path'], 800, 600);
            }
        }
        
        // Handle remove image
        if (isset($_POST['remove_image']) && $_POST['remove_image'] == '1') {
            if ($gambar_filename) {
                $uploader->delete($gambar_filename, 'soal');
            }
            $gambar_filename = null;
            $gambar_caption = '';
        }
        
        $stmt = $db->prepare("UPDATE soal SET pertanyaan = ?, gambar = ?, gambar_caption = ?, pilihan_a = ?, pilihan_b = ?, pilihan_c = ?, pilihan_d = ?, jawaban_benar = ?, pembahasan = ? WHERE id = ?");
        $stmt->bind_param("sssssssssi", $pertanyaan, $gambar_filename, $gambar_caption, $pilihan_a, $pilihan_b, $pilihan_c, $pilihan_d, $jawaban, $pembahasan, $id);
        
        if ($stmt->execute()) {
            setMessage('Soal berhasil diupdate!', 'success');
        } else {
            setMessage('Gagal mengupdate soal!', 'error');
        }
        redirect(ADMIN_URL . 'soal.php?ujian_id=' . $ujian_id);
    }
    
    if ($action == 'delete') {
        $id = intval($_POST['id']);
        
        // Delete image first
        $existing = $db->query("SELECT gambar FROM soal WHERE id = $id")->fetch_assoc();
        if ($existing && $existing['gambar']) {
            $uploader->delete($existing['gambar'], 'soal');
        }
        
        $stmt = $db->prepare("DELETE FROM soal WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            setMessage('Soal berhasil dihapus!', 'success');
        } else {
            setMessage('Gagal menghapus soal!', 'error');
        }
        redirect(ADMIN_URL . 'soal.php?ujian_id=' . $ujian_id);
    }
}

// Get all ujian for dropdown
$all_ujian = $db->query("
    SELECT u.*, k.nama_kelas 
    FROM ujian u 
    JOIN kelas k ON u.kelas_id = k.id 
    ORDER BY u.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

// Get current ujian info if selected
$current_ujian = null;
$soal = [];
if ($ujian_id > 0) {
    $result = $db->query("SELECT u.*, k.nama_kelas FROM ujian u JOIN kelas k ON u.kelas_id = k.id WHERE u.id = $ujian_id");
    $current_ujian = $result->fetch_assoc();
    
    // Get all questions for this exam
    $soal = $db->query("SELECT * FROM soal WHERE ujian_id = $ujian_id ORDER BY urutan")->fetch_all(MYSQLI_ASSOC);
}

$message = getMessage();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Soal - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <?php include 'sidebar.php'; ?>

    <div class="p-4 sm:ml-64">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">❓ Kelola Soal</h1>
            <p class="text-gray-600">Manajemen bank soal ujian (dengan upload gambar)</p>
        </div>

        <?php if ($message): ?>
        <div class="mb-6 bg-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-100 border border-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-400 text-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-700 px-4 py-3 rounded-lg">
            <?php echo $message['message']; ?>
        </div>
        <?php endif; ?>

        <!-- Select Ujian -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <label class="block text-gray-700 font-semibold mb-3">Pilih Ujian:</label>
            <select onchange="window.location.href='soal.php?ujian_id=' + this.value" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-lg">
                <option value="">-- Pilih Ujian --</option>
                <?php foreach ($all_ujian as $u): ?>
                <option value="<?php echo $u['id']; ?>" <?php echo $ujian_id == $u['id'] ? 'selected' : ''; ?>>
                    <?php echo $u['judul']; ?> (<?php echo $u['nama_kelas']; ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($current_ujian): ?>
        <!-- Current Exam Info -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl shadow-lg p-6 mb-6 text-white">
            <h2 class="text-2xl font-bold mb-2"><?php echo $current_ujian['judul']; ?></h2>
            <p class="mb-4"><?php echo $current_ujian['deskripsi']; ?></p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white/20 p-3 rounded-lg">
                    <p class="text-sm opacity-90">Kelas</p>
                    <p class="font-bold"><?php echo $current_ujian['nama_kelas']; ?></p>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <p class="text-sm opacity-90">Jumlah Soal</p>
                    <p class="font-bold"><?php echo count($soal); ?></p>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <p class="text-sm opacity-90">Durasi</p>
                    <p class="font-bold"><?php echo $current_ujian['durasi']; ?> menit</p>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <p class="text-sm opacity-90">KKM</p>
                    <p class="font-bold"><?php echo $current_ujian['passing_grade']; ?></p>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <button onclick="openModal('addModal')" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-200 shadow-lg">
                ➕ Tambah Soal (dengan Gambar)
            </button>
        </div>

        <!-- Questions List -->
        <div class="space-y-4">
            <?php if (empty($soal)): ?>
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center text-gray-500">
                <p class="text-4xl mb-4">📭</p>
                <p class="text-xl">Belum ada soal</p>
                <p class="mt-2">Klik tombol "Tambah Soal" untuk menambahkan soal baru</p>
            </div>
            <?php else: ?>
                <?php foreach ($soal as $index => $s): ?>
                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-bold text-gray-800">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm mr-2">
                                No. <?php echo $index + 1; ?>
                            </span>
                            <?php echo $s['pertanyaan']; ?>
                        </h3>
                        <div class="flex gap-2">
                            <button onclick='editSoal(<?php echo json_encode($s); ?>)' class="text-blue-600 hover:text-blue-800 text-2xl">
                                ✏️
                            </button>
                            <button onclick="deleteSoal(<?php echo $s['id']; ?>)" class="text-red-600 hover:text-red-800 text-2xl">
                                🗑️
                            </button>
                        </div>
                    </div>
                    
                    <!-- Gambar Soal (jika ada) -->
                    <?php if ($s['gambar']): ?>
                    <div class="mb-4 bg-gray-50 p-4 rounded-lg">
                        <img src="<?php echo BASE_URL; ?>uploads/soal/<?php echo $s['gambar']; ?>" 
                             alt="Gambar Soal" 
                             class="max-w-full h-auto rounded-lg shadow-md max-h-96 mx-auto">
                        <?php if ($s['gambar_caption']): ?>
                        <p class="text-sm text-gray-600 text-center mt-2 italic">
                            📷 <?php echo $s['gambar_caption']; ?>
                        </p>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="grid md:grid-cols-2 gap-3 mb-4">
                        <div class="p-3 rounded-lg border <?php echo $s['jawaban_benar'] == 'a' ? 'bg-green-50 border-green-500' : 'bg-gray-50'; ?>">
                            <span class="font-bold">A.</span> <?php echo $s['pilihan_a']; ?>
                            <?php if ($s['jawaban_benar'] == 'a'): ?><span class="ml-2 text-green-600">✓</span><?php endif; ?>
                        </div>
                        <div class="p-3 rounded-lg border <?php echo $s['jawaban_benar'] == 'b' ? 'bg-green-50 border-green-500' : 'bg-gray-50'; ?>">
                            <span class="font-bold">B.</span> <?php echo $s['pilihan_b']; ?>
                            <?php if ($s['jawaban_benar'] == 'b'): ?><span class="ml-2 text-green-600">✓</span><?php endif; ?>
                        </div>
                        <div class="p-3 rounded-lg border <?php echo $s['jawaban_benar'] == 'c' ? 'bg-green-50 border-green-500' : 'bg-gray-50'; ?>">
                            <span class="font-bold">C.</span> <?php echo $s['pilihan_c']; ?>
                            <?php if ($s['jawaban_benar'] == 'c'): ?><span class="ml-2 text-green-600">✓</span><?php endif; ?>
                        </div>
                        <div class="p-3 rounded-lg border <?php echo $s['jawaban_benar'] == 'd' ? 'bg-green-50 border-green-500' : 'bg-gray-50'; ?>">
                            <span class="font-bold">D.</span> <?php echo $s['pilihan_d']; ?>
                            <?php if ($s['jawaban_benar'] == 'd'): ?><span class="ml-2 text-green-600">✓</span><?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if ($s['pembahasan']): ?>
                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-200">
                        <p class="text-sm text-blue-800"><strong>💡 Pembahasan:</strong> <?php echo $s['pembahasan']; ?></p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-8 my-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Soal Baru</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="ujian_id" value="<?php echo $ujian_id; ?>">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Pertanyaan</label>
                    <textarea name="pertanyaan" rows="3" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <!-- Upload Gambar -->
                <div class="mb-4 bg-blue-50 p-4 rounded-lg border-2 border-dashed border-blue-300">
                    <label class="block text-gray-700 font-semibold mb-2">
                        📸 Gambar Soal (Opsional)
                    </label>
                    <input type="file" name="gambar" accept="image/*" onchange="previewImage(this, 'preview-add')" class="w-full px-4 py-2 border rounded-lg">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF, WEBP. Max: 5MB</p>
                    <div id="preview-add" class="mt-3 hidden">
                        <img src="" alt="Preview" class="max-w-full h-auto rounded-lg max-h-64">
                    </div>
                    <div class="mt-2">
                        <label class="block text-gray-600 text-sm mb-1">Caption Gambar (Opsional)</label>
                        <input type="text" name="gambar_caption" placeholder="Contoh: Gambar proses fotosintesis" class="w-full px-3 py-2 border rounded-lg text-sm">
                    </div>
                </div>
                
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Pilihan A</label>
                        <input type="text" name="pilihan_a" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Pilihan B</label>
                        <input type="text" name="pilihan_b" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Pilihan C</label>
                        <input type="text" name="pilihan_c" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Pilihan D</label>
                        <input type="text" name="pilihan_d" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Jawaban Benar</label>
                    <select name="jawaban_benar" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Jawaban</option>
                        <option value="a">A</option>
                        <option value="b">B</option>
                        <option value="c">C</option>
                        <option value="d">D</option>
                    </select>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Pembahasan (Opsional)</label>
                    <textarea name="pembahasan" rows="2" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-semibold">
                        Simpan Soal
                    </button>
                    <button type="button" onclick="closeModal('addModal')" class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-lg hover:bg-gray-400 font-semibold">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-8 my-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Soal</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="ujian_id" value="<?php echo $ujian_id; ?>">
                <input type="hidden" name="id" id="edit_id">
                <input type="hidden" name="remove_image" id="remove_image" value="0">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Pertanyaan</label>
                    <textarea name="pertanyaan" id="edit_pertanyaan" rows="3" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <!-- Upload Gambar -->
                <div class="mb-4 bg-blue-50 p-4 rounded-lg border-2 border-dashed border-blue-300">
                    <label class="block text-gray-700 font-semibold mb-2">
                        📸 Gambar Soal (Opsional)
                    </label>
                    
                    <!-- Current Image -->
                    <div id="current-image-container" class="hidden mb-3">
                        <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
                        <img id="current-image" src="" alt="Current Image" class="max-w-full h-auto rounded-lg max-h-48 mb-2">
                        <button type="button" onclick="removeCurrentImage()" class="text-red-600 hover:text-red-800 text-sm">
                            🗑️ Hapus Gambar
                        </button>
                    </div>
                    
                    <input type="file" name="gambar" accept="image/*" onchange="previewImage(this, 'preview-edit')" class="w-full px-4 py-2 border rounded-lg">
                    <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar</p>
                    <div id="preview-edit" class="mt-3 hidden">
                        <p class="text-sm text-gray-600 mb-2">Preview gambar baru:</p>
                        <img src="" alt="Preview" class="max-w-full h-auto rounded-lg max-h-64">
                    </div>
                    <div class="mt-2">
                        <label class="block text-gray-600 text-sm mb-1">Caption Gambar (Opsional)</label>
                        <input type="text" name="gambar_caption" id="edit_caption" placeholder="Contoh: Gambar proses fotosintesis" class="w-full px-3 py-2 border rounded-lg text-sm">
                    </div>
                </div>
                
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Pilihan A</label>
                        <input type="text" name="pilihan_a" id="edit_a" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Pilihan B</label>
                        <input type="text" name="pilihan_b" id="edit_b" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Pilihan C</label>
                        <input type="text" name="pilihan_c" id="edit_c" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Pilihan D</label>
                        <input type="text" name="pilihan_d" id="edit_d" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Jawaban Benar</label>
                    <select name="jawaban_benar" id="edit_jawaban" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="a">A</option>
                        <option value="b">B</option>
                        <option value="c">C</option>
                        <option value="d">D</option>
                    </select>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Pembahasan (Opsional)</label>
                    <textarea name="pembahasan" id="edit_pembahasan" rows="2" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 font-semibold">
                        Update Soal
                    </button>
                    <button type="button" onclick="closeModal('editModal')" class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-lg hover:bg-gray-400 font-semibold">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            const img = preview.querySelector('img');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    img.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.classList.add('hidden');
            }
        }
        
        function editSoal(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_pertanyaan').value = data.pertanyaan;
            document.getElementById('edit_a').value = data.pilihan_a;
            document.getElementById('edit_b').value = data.pilihan_b;
            document.getElementById('edit_c').value = data.pilihan_c;
            document.getElementById('edit_d').value = data.pilihan_d;
            document.getElementById('edit_jawaban').value = data.jawaban_benar;
            document.getElementById('edit_pembahasan').value = data.pembahasan || '';
            document.getElementById('edit_caption').value = data.gambar_caption || '';
            document.getElementById('remove_image').value = '0';
            
            // Show current image if exists
            const currentImageContainer = document.getElementById('current-image-container');
            const currentImage = document.getElementById('current-image');
            
            if (data.gambar) {
                currentImage.src = '<?php echo BASE_URL; ?>uploads/soal/' + data.gambar;
                currentImageContainer.classList.remove('hidden');
            } else {
                currentImageContainer.classList.add('hidden');
            }
            
            // Hide preview
            document.getElementById('preview-edit').classList.add('hidden');
            
            openModal('editModal');
        }
        
        function removeCurrentImage() {
            if (confirm('Yakin ingin menghapus gambar?')) {
                document.getElementById('remove_image').value = '1';
                document.getElementById('current-image-container').classList.add('hidden');
            }
        }
        
        function deleteSoal(id) {
            if (confirm('Yakin ingin menghapus soal ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="' + id + '"><input type="hidden" name="ujian_id" value="<?php echo $ujian_id; ?>">';
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

</body>
</html>