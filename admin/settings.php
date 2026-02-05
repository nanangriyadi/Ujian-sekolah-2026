<?php
require_once '../config.php';
require_once '../ImageUploader.php';
requireAdmin();

$db = Database::getInstance();
$uploader = new ImageUploader('uploads/');

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'update_settings') {
        // Update text settings
        $settings_to_update = ['nama_sekolah', 'alamat_sekolah', 'telepon_sekolah', 'email_sekolah', 'website_sekolah'];
        
        foreach ($settings_to_update as $key) {
            if (isset($_POST[$key])) {
                $value = trim($_POST[$key]);
                $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
                $stmt->bind_param("ss", $value, $key);
                $stmt->execute();
            }
        }
        
        setMessage('Pengaturan berhasil diupdate!', 'success');
        redirect(ADMIN_URL . 'settings.php');
    }
    
    if ($action == 'upload_logo') {
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == UPLOAD_ERR_OK) {
            // Get old logo
            $old_logo_result = $db->query("SELECT setting_value FROM settings WHERE setting_key = 'logo_sekolah'");
            $old_logo = $old_logo_result->fetch_assoc()['setting_value'];
            
            // Delete old logo
            if ($old_logo) {
                $uploader->delete($old_logo, 'logo');
            }
            
            // Upload new logo
            $upload_result = $uploader->upload($_FILES['logo'], 'logo');
            
            if ($upload_result['success']) {
                // Resize logo
                $uploader->resize($upload_result['path'], 400, 400);
                
                // Update database
                $filename = $upload_result['filename'];
                $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'logo_sekolah'");
                $stmt->bind_param("s", $filename);
                $stmt->execute();
                
                setMessage('Logo berhasil diupload!', 'success');
            } else {
                setMessage('Gagal upload logo: ' . $upload_result['message'], 'error');
            }
        } else {
            setMessage('Tidak ada file yang diupload!', 'error');
        }
        
        redirect(ADMIN_URL . 'settings.php');
    }
    
    if ($action == 'delete_logo') {
        // Get logo filename
        $logo_result = $db->query("SELECT setting_value FROM settings WHERE setting_key = 'logo_sekolah'");
        $logo = $logo_result->fetch_assoc()['setting_value'];
        
        if ($logo) {
            // Delete file
            $uploader->delete($logo, 'logo');
            
            // Update database
            $stmt = $db->prepare("UPDATE settings SET setting_value = NULL WHERE setting_key = 'logo_sekolah'");
            $stmt->execute();
            
            setMessage('Logo berhasil dihapus!', 'success');
        }
        
        redirect(ADMIN_URL . 'settings.php');
    }
}

// Get all settings
$settings_result = $db->query("SELECT * FROM settings");
$settings = [];
while ($row = $settings_result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$message = getMessage();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sekolah - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <?php include 'sidebar.php'; ?>

    <div class="p-4 sm:ml-64">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">⚙️ Pengaturan Sekolah</h1>
            <p class="text-gray-600">Konfigurasi logo dan informasi sekolah</p>
        </div>

        <?php if ($message): ?>
        <div class="mb-6 bg-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-100 border border-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-400 text-<?php echo $message['type'] == 'success' ? 'green' : 'red'; ?>-700 px-4 py-3 rounded-lg">
            <?php echo $message['message']; ?>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Logo Sekolah -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">🏫 Logo Sekolah</h2>
                    
                    <!-- Current Logo -->
                    <div class="mb-6 text-center">
                        <?php if (!empty($settings['logo_sekolah'])): ?>
                            <img src="<?php echo BASE_URL; ?>uploads/logo/<?php echo $settings['logo_sekolah']; ?>" 
                                 alt="Logo Sekolah" 
                                 class="max-w-full h-auto rounded-lg shadow-md max-h-64 mx-auto mb-4">
                            <form method="POST" action="" onsubmit="return confirm('Yakin ingin menghapus logo?')">
                                <input type="hidden" name="action" value="delete_logo">
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                    🗑️ Hapus Logo
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="bg-gray-100 rounded-lg p-12 mb-4">
                                <p class="text-gray-400 text-4xl mb-2">🏫</p>
                                <p class="text-gray-500 text-sm">Belum ada logo</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Upload Form -->
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="upload_logo">
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Upload Logo Baru</label>
                            <input type="file" name="logo" accept="image/*" required 
                                   onchange="previewLogo(this)"
                                   class="w-full px-4 py-2 border rounded-lg">
                            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Max: 5MB</p>
                        </div>
                        
                        <!-- Preview -->
                        <div id="logo-preview" class="hidden mb-4">
                            <p class="text-sm text-gray-600 mb-2">Preview:</p>
                            <img src="" alt="Preview" class="max-w-full h-auto rounded-lg max-h-48 mx-auto">
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 font-semibold">
                            📤 Upload Logo
                        </button>
                    </form>
                    
                    <div class="mt-6 bg-blue-50 p-4 rounded-lg">
                        <p class="text-xs text-blue-800">
                            <strong>💡 Tips:</strong> Gunakan logo dengan ukuran persegi (misal 500x500px) untuk hasil terbaik.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Informasi Sekolah -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">📝 Informasi Sekolah</h2>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="update_settings">
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" 
                                   value="<?php echo htmlspecialchars($settings['nama_sekolah'] ?? ''); ?>"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                                   placeholder="Contoh: SD Negeri 1 Jakarta">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Alamat</label>
                            <textarea name="alamat_sekolah" rows="2"
                                      class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                                      placeholder="Jl. Pendidikan No. 123, Jakarta"><?php echo htmlspecialchars($settings['alamat_sekolah'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Telepon</label>
                                <input type="text" name="telepon_sekolah" 
                                       value="<?php echo htmlspecialchars($settings['telepon_sekolah'] ?? ''); ?>"
                                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="(021) 12345678">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Email</label>
                                <input type="email" name="email_sekolah" 
                                       value="<?php echo htmlspecialchars($settings['email_sekolah'] ?? ''); ?>"
                                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="info@sekolah.sch.id">
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">Website</label>
                            <input type="url" name="website_sekolah" 
                                   value="<?php echo htmlspecialchars($settings['website_sekolah'] ?? ''); ?>"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                                   placeholder="https://sekolah.sch.id">
                        </div>
                        
                        <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-semibold">
                            💾 Simpan Perubahan
                        </button>
                    </form>
                </div>
                
                <!-- Preview Card -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mt-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">👁️ Preview</h2>
                    <p class="text-sm text-gray-600 mb-4">Ini adalah tampilan informasi sekolah yang akan muncul di halaman ujian:</p>
                    
                    <div class="border-2 border-gray-200 rounded-xl p-6 bg-gradient-to-r from-blue-50 to-purple-50">
                        <div class="flex items-center mb-4">
                            <?php if (!empty($settings['logo_sekolah'])): ?>
                                <img src="<?php echo BASE_URL; ?>uploads/logo/<?php echo $settings['logo_sekolah']; ?>" 
                                     alt="Logo" 
                                     class="w-16 h-16 rounded-lg shadow-md mr-4 object-cover">
                            <?php else: ?>
                                <div class="w-16 h-16 bg-blue-200 rounded-lg mr-4 flex items-center justify-center">
                                    <span class="text-2xl">🏫</span>
                                </div>
                            <?php endif; ?>
                            
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">
                                    <?php echo htmlspecialchars($settings['nama_sekolah'] ?? 'Nama Sekolah'); ?>
                                </h3>
                                <p class="text-sm text-gray-600">
                                    <?php echo htmlspecialchars($settings['alamat_sekolah'] ?? 'Alamat Sekolah'); ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="flex items-center">
                                <span class="mr-2">📞</span>
                                <span class="text-gray-700"><?php echo htmlspecialchars($settings['telepon_sekolah'] ?? '-'); ?></span>
                            </div>
                            <div class="flex items-center">
                                <span class="mr-2">📧</span>
                                <span class="text-gray-700"><?php echo htmlspecialchars($settings['email_sekolah'] ?? '-'); ?></span>
                            </div>
                            <div class="flex items-center col-span-2">
                                <span class="mr-2">🌐</span>
                                <span class="text-blue-600"><?php echo htmlspecialchars($settings['website_sekolah'] ?? '-'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <script>
        function previewLogo(input) {
            const preview = document.getElementById('logo-preview');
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
    </script>

</body>
</html>