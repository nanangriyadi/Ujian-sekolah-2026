<?php
/**
 * Image Upload Helper Class
 * Handle upload gambar untuk soal dan logo sekolah
 */

class ImageUploader {
    
    private $upload_path;
    private $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    private $max_size = 5242880; // 5MB in bytes
    
    public function __construct($upload_path = 'uploads/') {
        $this->upload_path = rtrim($upload_path, '/') . '/';
        
        // Create upload directory if not exists
        if (!is_dir($this->upload_path)) {
            mkdir($this->upload_path, 0755, true);
        }
    }
    
    /**
     * Upload image file
     * 
     * @param array $file $_FILES array
     * @param string $subfolder Subfolder name (soal, logo, etc)
     * @return array ['success' => bool, 'filename' => string, 'message' => string]
     */
    public function upload($file, $subfolder = '') {
        try {
            // Validate file uploaded
            if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
                throw new Exception('Tidak ada file yang diupload');
            }
            
            // Check upload errors
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception($this->getUploadErrorMessage($file['error']));
            }
            
            // Validate file type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            
            if (!in_array($mime_type, $this->allowed_types)) {
                throw new Exception('Tipe file tidak diizinkan. Hanya JPG, PNG, GIF, dan WEBP yang diperbolehkan.');
            }
            
            // Validate file size
            if ($file['size'] > $this->max_size) {
                throw new Exception('Ukuran file terlalu besar. Maksimal 5MB.');
            }
            
            // Validate image
            $image_info = getimagesize($file['tmp_name']);
            if ($image_info === false) {
                throw new Exception('File bukan gambar yang valid.');
            }
            
            // Generate unique filename
            $extension = $this->getExtensionFromMime($mime_type);
            $filename = $this->generateUniqueFilename($extension);
            
            // Create subfolder if specified
            $target_path = $this->upload_path;
            if (!empty($subfolder)) {
                $target_path .= rtrim($subfolder, '/') . '/';
                if (!is_dir($target_path)) {
                    mkdir($target_path, 0755, true);
                }
            }
            
            $target_file = $target_path . $filename;
            
            // Move uploaded file
            if (!move_uploaded_file($file['tmp_name'], $target_file)) {
                throw new Exception('Gagal memindahkan file.');
            }
            
            // Set permission
            chmod($target_file, 0644);
            
            return [
                'success' => true,
                'filename' => $filename,
                'path' => $target_file,
                'url' => $this->getUrl($subfolder, $filename),
                'message' => 'File berhasil diupload'
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'filename' => null,
                'message' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Delete uploaded file
     */
    public function delete($filename, $subfolder = '') {
        $file_path = $this->upload_path;
        if (!empty($subfolder)) {
            $file_path .= rtrim($subfolder, '/') . '/';
        }
        $file_path .= $filename;
        
        if (file_exists($file_path)) {
            return unlink($file_path);
        }
        
        return false;
    }
    
    /**
     * Get file URL
     */
    public function getUrl($subfolder, $filename) {
        $url = BASE_URL . 'uploads/';
        if (!empty($subfolder)) {
            $url .= rtrim($subfolder, '/') . '/';
        }
        $url .= $filename;
        return $url;
    }
    
    /**
     * Generate unique filename
     */
    private function generateUniqueFilename($extension) {
        return time() . '_' . uniqid() . '.' . $extension;
    }
    
    /**
     * Get extension from MIME type
     */
    private function getExtensionFromMime($mime_type) {
        $mime_map = [
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];
        
        return isset($mime_map[$mime_type]) ? $mime_map[$mime_type] : 'jpg';
    }
    
    /**
     * Get upload error message
     */
    private function getUploadErrorMessage($error_code) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File terlalu besar (melebihi upload_max_filesize)',
            UPLOAD_ERR_FORM_SIZE => 'File terlalu besar (melebihi MAX_FILE_SIZE)',
            UPLOAD_ERR_PARTIAL => 'File hanya terupload sebagian',
            UPLOAD_ERR_NO_FILE => 'Tidak ada file yang diupload',
            UPLOAD_ERR_NO_TMP_DIR => 'Folder temporary tidak ditemukan',
            UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk',
            UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh extension'
        ];
        
        return isset($errors[$error_code]) ? $errors[$error_code] : 'Error upload tidak diketahui';
    }
    
    /**
     * Resize image (optional)
     */
    public function resize($source_file, $max_width = 800, $max_height = 600) {
        $image_info = getimagesize($source_file);
        if ($image_info === false) {
            return false;
        }
        
        list($orig_width, $orig_height, $image_type) = $image_info;
        
        // Calculate new dimensions
        $ratio = min($max_width / $orig_width, $max_height / $orig_height);
        
        if ($ratio >= 1) {
            return true; // No resize needed
        }
        
        $new_width = round($orig_width * $ratio);
        $new_height = round($orig_height * $ratio);
        
        // Create image resource
        switch ($image_type) {
            case IMAGETYPE_JPEG:
                $source = imagecreatefromjpeg($source_file);
                break;
            case IMAGETYPE_PNG:
                $source = imagecreatefrompng($source_file);
                break;
            case IMAGETYPE_GIF:
                $source = imagecreatefromgif($source_file);
                break;
            case IMAGETYPE_WEBP:
                $source = imagecreatefromwebp($source_file);
                break;
            default:
                return false;
        }
        
        // Create new image
        $new_image = imagecreatetruecolor($new_width, $new_height);
        
        // Preserve transparency for PNG and GIF
        if ($image_type == IMAGETYPE_PNG || $image_type == IMAGETYPE_GIF) {
            imagealphablending($new_image, false);
            imagesavealpha($new_image, true);
            $transparent = imagecolorallocatealpha($new_image, 255, 255, 255, 127);
            imagefilledrectangle($new_image, 0, 0, $new_width, $new_height, $transparent);
        }
        
        // Resize
        imagecopyresampled($new_image, $source, 0, 0, 0, 0, $new_width, $new_height, $orig_width, $orig_height);
        
        // Save
        switch ($image_type) {
            case IMAGETYPE_JPEG:
                imagejpeg($new_image, $source_file, 90);
                break;
            case IMAGETYPE_PNG:
                imagepng($new_image, $source_file, 9);
                break;
            case IMAGETYPE_GIF:
                imagegif($new_image, $source_file);
                break;
            case IMAGETYPE_WEBP:
                imagewebp($new_image, $source_file, 90);
                break;
        }
        
        // Free memory
        imagedestroy($source);
        imagedestroy($new_image);
        
        return true;
    }
}
?>