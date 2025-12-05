<?php

if (!function_exists('uploadMealImage')) {
    function uploadMealImage($file, $upload_dir = '../../public/uploads/meals/') {
        if (!isset($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'File upload error'];
        }

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024;

        if (!in_array($file['type'], $allowed_types)) {
            return ['success' => false, 'message' => 'Invalid file type. Only JPEG, PNG, GIF, and WebP allowed'];
        }

        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'File size exceeds 5MB limit'];
        }

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $file_name = 'meal_' . time() . '_' . uniqid() . '.' . $file_extension;
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($file['tmp_name'], $file_path)) {
            return [
                'success' => true,
                'message' => 'File uploaded successfully',
                'file_name' => $file_name,
                'file_path' => $file_path,
                'url' => '/aunt-joy-restaurant/public/uploads/meals/' . $file_name
            ];
        }

        return ['success' => false, 'message' => 'Failed to move uploaded file'];
    }
}

if (!function_exists('deleteFile')) {
    function deleteFile($file_path) {
        if (file_exists($file_path)) {
            if (unlink($file_path)) {
                return ['success' => true, 'message' => 'File deleted successfully'];
            }
            return ['success' => false, 'message' => 'Failed to delete file'];
        }
        return ['success' => false, 'message' => 'File not found'];
    }
}

if (!function_exists('getFileSize')) {
    function getFileSize($file_path) {
        if (file_exists($file_path)) {
            $size = filesize($file_path);
            if ($size >= 1024 * 1024) {
                return round($size / (1024 * 1024), 2) . ' MB';
            } elseif ($size >= 1024) {
                return round($size / 1024, 2) . ' KB';
            }
            return $size . ' B';
        }
        return 'Unknown';
    }
}

if (!function_exists('getFileExtension')) {
    function getFileExtension($filename) {
        return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    }
}

if (!function_exists('isImageFile')) {
    function isImageFile($file_path) {
        $image_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = getFileExtension($file_path);
        return in_array($extension, $image_types);
    }
}

if (!function_exists('sanitizeFilename')) {
    function sanitizeFilename($filename) {
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        $filename = preg_replace('/_+/', '_', $filename);
        return trim($filename, '_');
    }
}

if (!function_exists('validateUploadDirectory')) {
    function validateUploadDirectory($dir_path) {
        if (!is_dir($dir_path)) {
            if (!mkdir($dir_path, 0755, true)) {
                return ['success' => false, 'message' => 'Failed to create directory'];
            }
        }

        if (!is_writable($dir_path)) {
            return ['success' => false, 'message' => 'Directory is not writable'];
        }

        return ['success' => true];
    }
}

?>
