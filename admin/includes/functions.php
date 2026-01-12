<?php
require_once(__DIR__.'/../../models/Person.php');
// File upload handler
function handleUpload($fileInput, $uploadDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp']) {
    
//check if file is uploaded
if (!isset($_FILES[$fileInput]) || $_FILES[$fileInput]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['error' => 'No file selected'];
    }
    
    $file = $_FILES[$fileInput];
    
    // Check for errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'Upload error: ' . $file['error']];
    }
    
    // Check file size (5MB max)
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['error' => 'File too large. Max 5MB'];
    }
    
    // Get file extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Validate file type
    if (!in_array($ext, $allowedTypes)) {
        return ['error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes)];
    }
    
    // Generate unique filename
    $filename = uniqid() . '.' . $ext;
    $uploadPath = $uploadDir . '/' . $filename;
    
    // Create directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return [
            'success' => true,
            'filename' => $filename,
            'path' => $uploadPath,
            'url' => 'uploads/' . basename($uploadDir) . '/' . $filename
        ];
    }
    
    return ['error' => 'Failed to upload file'];
}





// Delete old file
function deleteOldFile($filePath) {
    if ($filePath && file_exists($filePath) && is_file($filePath)) {
        unlink($filePath);
        return true;
    }
    return false;
}

// Sanitize input
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Get current tab
function getCurrentTab() {
    return isset($_GET['tab']) ? sanitize($_GET['tab']) : 'personal';
}

// Display message
function showMessage($type, $text) {
    $classes = [
        'success' => 'alert-success',
        'error' => 'alert-error',
        'info' => 'alert-info',
        'warning' => 'alert-warning'
    ];
    
    $class = isset($classes[$type]) ? $classes[$type] : 'alert-info';
    
    return '<div class="alert ' . $class . '">' . sanitize($text) . '</div>';
}

// Load Person class and data
function getPersonData() {
    static $personData = null;
    
    if ($personData === null) {
        // Try to load from Person class first
        $personClassPath = __DIR__ . '/../../models/Person.php';
        if (file_exists($personClassPath)) {
            require_once($personClassPath);
            if (class_exists('Person')) {
                $person = new Person();
                if (method_exists($person, 'getData')) {
                    $personData = $person->getData();
                }
            }
        }
        
        // Fallback to direct JSON file
        if ($personData === null) {
            $jsonFile = __DIR__ . '/../../data/person.json'; // Adjust path as needed
            if (file_exists($jsonFile)) {
                $json = file_get_contents($jsonFile);
                $personData = json_decode($json, true);
            } else {
                $personData = [];
            }
        }
    }
    
    return $personData;
}

// Save person data
function savePersonData($data) {
    $jsonFile = __DIR__ . '/../../data/person.json'; // Adjust path as needed
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
    // Ensure directory exists
    $dir = dirname($jsonFile);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    return file_put_contents($jsonFile, $json) !== false;
}

// Get specific person field
function getPersonField($field, $default = '') {
    $data = getPersonData();
    return $data[$field] ?? $default;
}

// Get base URL for admin
function adminUrl($path = '') {
    $base = dirname($_SERVER['PHP_SELF']);
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

// Render a view with data
function renderView($viewName, $data = []) {
    $viewPath = __DIR__ . '/views/' . $viewName . '.php';
    
    if (file_exists($viewPath)) {
        // Extract data to make variables available in view
        extract($data);
        
        // Start output buffering
        ob_start();
        include($viewPath);
        return ob_get_clean();
    }
    
    return '<div class="alert alert-error">View not found: ' . $viewName . '</div>';
}
?>