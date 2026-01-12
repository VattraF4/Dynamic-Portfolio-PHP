<?php
require_once(__DIR__.'/../includes/functions.php');
require_once(__DIR__.'/../includes/auth.php');
require_once(__DIR__.'/../../models/Person.php');
requireAuth();

$person = new Person();
$message = '';

$personal = $person->get('personal');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['personal_info'])) {
    $personalData = [
        'first_name' => sanitize($_POST['first_name'] ?? ''),
        'last_name' => sanitize($_POST['last_name'] ?? ''),
        'email' => sanitize($_POST['email'] ?? ''),
        'phone' => isset($_POST['phone']) ? 
                   array_filter(array_map('trim', explode("\n", $_POST['phone']))) : [],
        'location' => sanitize($_POST['location'] ?? ''),
        'title' => sanitize($_POST['title'] ?? ''),
        'description' => sanitize($_POST['description'] ?? ''),
        'status' => sanitize($_POST['status'] ?? 'Available'),
        'profile_image' => sanitize($_POST['profile_image'] ?? 'assets/images/profile.jpg'),
        'about_image' => sanitize($_POST['about_image'] ?? 'assets/images/about.jpg')
    ];
    
    // Handle file uploads
    if (isset($_FILES['profile_image_upload']['error']) && $_FILES['profile_image_upload']['error'] === UPLOAD_ERR_OK) {
        $result = handleUpload('profile_image_upload', '/../../uploads/profile');
        if (isset($result['success'])) {
            $personalData['profile_image'] = $result['url'];
        } elseif (isset($result['error'])) {
            $message = showMessage('error', $result['error']);
        }
    }
    
    if (isset($_FILES['about_image_upload']['error']) && $_FILES['about_image_upload']['error'] === UPLOAD_ERR_OK) {
        $result = handleUpload('about_image_upload', '../../uploads/profile');
        if (isset($result['success'])) {
            $personalData['about_image'] = $result['url'];
        } elseif (isset($result['error'])) {
            $message = showMessage('error', $result['error']);
        }
    }
    
    $person->set('personal', $personalData);
    $message = showMessage('success', 'Personal information saved successfully!');
}

$personal = $person->get('personal');
?>