<?php
require_once(__DIR__.'/../includes/functions.php');
require_once(__DIR__.'/../includes/auth.php');
require_once(__DIR__.'/../../models/Person.php');

requireAuth();

$person = new Person();
$project = $person -> get('projects');
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['projects_info'])) {
        $projects = [];
        if (isset($_POST['project_title']) && is_array($_POST['project_title'])) {
            foreach ($_POST['project_title'] as $index => $projectTitle) {
                if (!empty(trim($projectTitle))) {
                    $projectData = [
                        'title' => sanitize($projectTitle),
                        'category' => sanitize($_POST['project_category'][$index] ?? 'web'),
                        'description' => sanitize($_POST['project_description'][$index] ?? ''),
                        'tags' => isset($_POST['project_tags'][$index]) ? 
                                 array_filter(array_map('trim', explode(',', $_POST['project_tags'][$index]))) : [],
                        'link' => sanitize($_POST['project_link'][$index] ?? ''),
                        'image' => sanitize($_POST['project_image'][$index] ?? 'assets/images/projects/default.jpg')
                    ];
                    
                    // Handle project image upload
                    if (isset($_FILES['project_image_upload']['name'][$index]) && 
                        $_FILES['project_image_upload']['error'][$index] === UPLOAD_ERR_OK) {
                        
                        // Create temporary file array
                        $fileArray = [
                            'name' => $_FILES['project_image_upload']['name'][$index],
                            'type' => $_FILES['project_image_upload']['type'][$index],
                            'tmp_name' => $_FILES['project_image_upload']['tmp_name'][$index],
                            'error' => $_FILES['project_image_upload']['error'][$index],
                            'size' => $_FILES['project_image_upload']['size'][$index]
                        ];
                        
                        // Save to global FILES
                        $_FILES['temp_upload'] = $fileArray;
                        
                        $result = handleUpload('temp_upload', '../../uploads/projects');
                        if (isset($result['success'])) {
                            $projectData['image'] = $result['url'];
                        }
                    }
                    
                    $projects[] = $projectData;
                }
            }
        }
        
        $person->set('projects', $projects);
        $message = showMessage('success', 'Projects saved successfully! (' . count($projects) . ' projects)');
        
    } elseif (isset($_POST['add_project'])) {
        $projects = $person->get('projects', []);
        $projects[] = [
            'title' => '',
            'category' => 'web',
            'description' => '',
            'tags' => [],
            'link' => '',
            'image' => 'assets/images/projects/default.jpg'
        ];
        $person->set('projects', $projects);
        $message = showMessage('info', 'New project form added. Fill in the details and save.');
        
    } elseif (isset($_POST['remove_project'])) {
        $projectIndex = (int)$_POST['remove_project'];
        $projects = $person->get('projects', []);
        
        if (isset($projects[$projectIndex])) {
            // Delete associated image if it exists
            $imagePath = '../../' . $projects[$projectIndex]['image'];
            deleteOldFile($imagePath);
            
            array_splice($projects, $projectIndex, 1);
            $person->set('projects', $projects);
            $message = showMessage('success', 'Project removed successfully!');
        }
    }
}

$projects = $person->get('projects', []);
?>