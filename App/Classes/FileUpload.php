<?php
namespace App\Classes;

class FileUpload {
    private $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private $uploadDir;
    private $maxSize = 5242880; // 5MB
    
    public function __construct($uploadDir = 'uploads/') {
        $this->uploadDir = $uploadDir;
    }
    
    // Upload file
    public function upload($file, $prefix = 'file') {
        // Check if file was uploaded
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'No file uploaded or upload error.'];
        }
        
        // Check file size
        if ($file['size'] > $this->maxSize) {
            return ['success' => false, 'error' => 'File size exceeds limit (5MB).'];
        }
        
        // Get file extension
        $filename = $file['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        // Check extension
        if (!in_array($ext, $this->allowedExtensions)) {
            return ['success' => false, 'error' => 'Invalid file type. Allowed: JPG, PNG, GIF, WEBP'];
        }
        
        // Generate unique filename
        $newFilename = $prefix . '_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
        $uploadPath = $this->uploadDir . $newFilename;
        
        // Move file
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return ['success' => true, 'filename' => $newFilename];
        } else {
            return ['success' => false, 'error' => 'Failed to move uploaded file.'];
        }
    }
    
    // Delete file
    public function delete($filename) {
        $filePath = $this->uploadDir . $filename;
        if ($filename && file_exists($filePath)) {
            return unlink($filePath);
        }
        return false;
    }
    
    // Set allowed extensions
    public function setAllowedExtensions($extensions) {
        $this->allowedExtensions = $extensions;
    }
    
    // Set max file size
    public function setMaxSize($size) {
        $this->maxSize = $size;
    }
}

