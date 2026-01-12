<?php
// ... existing code ...

// ============ FILE UPLOAD FUNCTIONS ============

function handleFileUpload($fieldName, $uploadDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'])
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // No file uploaded
    }

    $file = $_FILES[$fieldName];

    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'File upload error: ' . $file['error']];
    }

    // Check file size (max 5MB)
    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        return ['error' => 'File is too large. Maximum size is 5MB.'];
    }

    // Get file extension
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Validate file type
    if (!in_array($fileExt, $allowedTypes)) {
        return ['error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes)];
    }

    // Generate unique filename
    $uniqueName = uniqid('img_', true) . '.' . $fileExt;
    $uploadPath = $uploadDir . '/' . $uniqueName;

    // Create directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return ['success' => true, 'path' => $uploadPath];
    } else {
        return ['error' => 'Failed to move uploaded file.'];
    }
}

function deleteOldFile($filePath)
{
    if ($filePath && file_exists($filePath) && !strpos($filePath, 'default.')) {
        unlink($filePath);
    }
}

// Define upload directories
$uploadBase = realpath(__DIR__.'/../uploads');
$profileUploadDir = $uploadBase . '/profile';
$projectUploadDir = $uploadBase . '/projects';

// ============ HANDLE FILE UPLOADS ============

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Handle profile image upload
    if (isset($_FILES['profile_image_upload']) && $_FILES['profile_image_upload']['error'] !== UPLOAD_ERR_NO_FILE) {
        $result = handleFileUpload('profile_image_upload', $profileUploadDir);

        if (isset($result['success'])) {
            // Delete old profile image if it exists
            if (!empty($personal['profile_image']) && strpos($personal['profile_image'], 'uploads/') !== false) {
                deleteOldFile('../' . $personal['profile_image']);
            }

            // Update personal data with new image path
            $personal['profile_image'] = 'uploads/profile/' . basename($result['path']);
            $person->set('personal.profile_image', $personal['profile_image']);
            $message = '<div class="alert success">Profile image uploaded successfully!</div>';
        } elseif (isset($result['error'])) {
            $message = '<div class="alert error">' . $result['error'] . '</div>';
        }
    }

    // Handle about image upload
    if (isset($_FILES['about_image_upload']) && $_FILES['about_image_upload']['error'] !== UPLOAD_ERR_NO_FILE) {
        $result = handleFileUpload('about_image_upload', $profileUploadDir);

        if (isset($result['success'])) {
            // Delete old about image if it exists
            if (!empty($personal['about_image']) && strpos($personal['about_image'], 'uploads/') !== false) {
                deleteOldFile('../' . $personal['about_image']);
            }

            // Update personal data with new image path
            $personal['about_image'] = 'uploads/profile/' . basename($result['path']);
            $person->set('personal.about_image', $personal['about_image']);
            $message = '<div class="alert success">About image uploaded successfully!</div>';
        } elseif (isset($result['error'])) {
            $message = '<div class="alert error">' . $result['error'] . '</div>';
        }
    }

    // Handle project image uploads
    if (isset($_FILES['project_image_upload']) && is_array($_FILES['project_image_upload']['name'])) {
        foreach ($_FILES['project_image_upload']['name'] as $index => $fileName) {
            if ($_FILES['project_image_upload']['error'][$index] === UPLOAD_ERR_OK) {
                // Create a temporary file array for single file
                $fileArray = [
                    'name' => $_FILES['project_image_upload']['name'][$index],
                    'type' => $_FILES['project_image_upload']['type'][$index],
                    'tmp_name' => $_FILES['project_image_upload']['tmp_name'][$index],
                    'error' => $_FILES['project_image_upload']['error'][$index],
                    'size' => $_FILES['project_image_upload']['size'][$index]
                ];

                // Save to temp variable
                $_FILES['temp_project_upload'] = $fileArray;

                $result = handleFileUpload('temp_project_upload', $projectUploadDir);

                if (isset($result['success'])) {
                    // Update the project image field
                    if (isset($projects[$index])) {
                        // Delete old project image if it exists
                        if (!empty($projects[$index]['image']) && strpos($projects[$index]['image'], 'uploads/') !== false) {
                            deleteOldFile('../' . $projects[$index]['image']);
                        }

                        $projects[$index]['image'] = __DIR__.'/../uploads/projects/' . basename($result['path']);
                    }
                    $message = '<div class="alert success">Project image uploaded successfully!</div>';
                } elseif (isset($result['error'])) {
                    $message = '<div class="alert error">Project image error: ' . $result['error'] . '</div>';
                }
            }
        }

        // Save updated projects
        if (isset($projects)) {
            $person->set('projects', $projects);
        }
    }

    // ... rest of your existing POST handlers ...
}