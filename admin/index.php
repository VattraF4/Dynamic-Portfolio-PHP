<?php
ob_clean();
session_start();

// Authentication check
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Redirect to login page
    header('Location: ../auth/login.php');
    exit;
}

include('../models/Person.php');

$person = new Person();
$message = '';

// Get current data BEFORE any processing
$personal = $person->get('personal');
$social = $person->get('social');
$skills = $person->get('skills');
$projects = $person->get('projects');

// Handle all form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle personal info
    if (isset($_POST['personal_info'])) {
        $personalData = [
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'phone' => isset($_POST['phone']) ? array_filter(explode("\n", str_replace("\r", "", $_POST['phone']))) : [''],
            'location' => $_POST['location'] ?? '',
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'status' => $_POST['status'] ?? 'Available'
        ];
        $person->set('personal', $personalData);
        $personal = $personalData; // Update local variable
        $message = '<div class="alert success">Personal information saved successfully!</div>';
    }
    
    // Handle social info
    elseif (isset($_POST['social_info'])) {
        $socialData = [
            'github' => $_POST['github'] ?? '',
            'linkedin' => $_POST['linkedin'] ?? '',
            'twitter' => $_POST['twitter'] ?? '',
            'instagram' => $_POST['instagram'] ?? '',
            'facebook' => $_POST['facebook'] ?? ''
        ];
        $person->set('social', $socialData);
        $social = $socialData; // Update local variable
        $message = '<div class="alert success">Social links saved successfully!</div>';
    }
    
    // Handle skills - FIXED VERSION
    elseif (isset($_POST['skills_info'])) {
        $skills = [];
        if (isset($_POST['skill_name']) && is_array($_POST['skill_name'])) {
            foreach ($_POST['skill_name'] as $index => $skillName) {
                if (!empty(trim($skillName))) {
                    $skills[] = [
                        'name' => $skillName,
                        'percentage' => $_POST['skill_percentage'][$index] ?? 0,
                        'icon' => $_POST['skill_icon'][$index] ?? 'fab fa-code',
                        'description' => $_POST['skill_description'][$index] ?? ''
                    ];
                }
            }
        }
        $person->set('skills', $skills);
        $message = '<div class="alert success">Skills saved successfully! (' . count($skills) . ' skills)</div>';
    }
    
    // Handle projects - FIXED VERSION
    elseif (isset($_POST['projects_info'])) {
        $projects = [];
        if (isset($_POST['project_title']) && is_array($_POST['project_title'])) {
            foreach ($_POST['project_title'] as $index => $projectTitle) {
                if (!empty(trim($projectTitle))) {
                    $projects[] = [
                        'title' => $projectTitle,
                        'category' => $_POST['project_category'][$index] ?? 'web',
                        'description' => $_POST['project_description'][$index] ?? '',
                        'tags' => isset($_POST['project_tags'][$index]) ? 
                                 array_filter(array_map('trim', explode(',', $_POST['project_tags'][$index]))) : [],
                        'link' => $_POST['project_link'][$index] ?? ''
                    ];
                }
            }
        }
        $person->set('projects', $projects);
        $message = '<div class="alert success">Projects saved successfully! (' . count($projects) . ' projects)</div>';
    }
    
    // Handle add skill row - FIXED
    elseif (isset($_POST['add_skill'])) {
        // Add empty skill to the array
        $skills[] = [
            'name' => '',
            'percentage' => 0,
            'icon' => 'fab fa-code',
            'description' => ''
        ];
        $person->set('skills', $skills);
        $message = '<div class="alert info">Empty skill row added. Fill in the details and click "Save Skills".</div>';
    }
    
    // Handle remove skill - FIXED
    elseif (isset($_POST['remove_skill'])) {
        $skill_index = (int)$_POST['remove_skill'];
        if (isset($skills[$skill_index])) {
            array_splice($skills, $skill_index, 1);
            $person->set('skills', $skills);
            $message = '<div class="alert success">Skill removed successfully!</div>';
        } else {
            $message = '<div class="alert error">Skill not found!</div>';
        }
    }
    
    // Handle add project row - FIXED
    elseif (isset($_POST['add_project'])) {
        // Add empty project to the array
        $projects[] = [
            'title' => '',
            'category' => 'web',
            'description' => '',
            'tags' => [],
            'link' => ''
        ];
        $person->set('projects', $projects);
        $message = '<div class="alert info">Empty project row added. Fill in the details and click "Save Projects".</div>';
    }
    
    // Handle remove project - FIXED
    elseif (isset($_POST['remove_project'])) {
        $project_index = (int)$_POST['remove_project'];
        if (isset($projects[$project_index])) {
            array_splice($projects, $project_index, 1);
            $person->set('projects', $projects);
            $message = '<div class="alert success">Project removed successfully!</div>';
        } else {
            $message = '<div class="alert error">Project not found!</div>';
        }
    }
    
    // Handle reset
    elseif (isset($_POST['reset_data'])) {
        $person->resetData();
        $personal = $person->get('personal');
        $social = $person->get('social');
        $skills = $person->get('skills');
        $projects = $person->get('projects');
        $message = '<div class="alert success">All data has been reset to defaults!</div>';
    }
}

// Handle GET actions
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'reset' && isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
        $person->resetData();
        $personal = $person->get('personal');
        $social = $person->get('social');
        $skills = $person->get('skills');
        $projects = $person->get('projects');
        $message = '<div class="alert success">All data has been reset to defaults!</div>';
    }
}

// Determine current tab
$current_tab = isset($_GET['tab']) ? $_GET['tab'] : 'personal';

// Get updated data after any changes
$skills = $person->get('skills');
$projects = $person->get('projects');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ... (keep the same CSS styles from previous version) ... */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            padding: 20px;
        }
        
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .admin-header {
            background: #2c3e50;
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .admin-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .admin-nav {
            background: #34495e;
            display: flex;
            flex-wrap: wrap;
        }
        
        .nav-link {
            padding: 15px 25px;
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .nav-link:hover,
        .nav-link.active {
            background: #2c3e50;
            color: white;
            border-bottom: 3px solid #3498db;
        }
        
        .alert {
            padding: 12px 20px;
            margin: 20px;
            border-radius: 5px;
            font-weight: 500;
        }
        
        .alert.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert.info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .tab-content {
            padding: 30px;
        }
        
        .form-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid #e9ecef;
        }
        
        .form-section h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #495057;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }
        
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
            margin-bottom: 0;
        }
        
        .array-item {
            background: white;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
            margin-bottom: 15px;
            position: relative;
        }
        
        .remove-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #e74c3c;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .remove-btn:hover {
            background: #c0392b;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
        }
        
        .btn-secondary {
            background: #2ecc71;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #27ae60;
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .btn-info {
            background: #f39c12;
            color: white;
        }
        
        .btn-info:hover {
            background: #d68910;
        }
        
        .preview-box {
            background: white;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
            margin-top: 20px;
        }
        
        .preview-box h4 {
            margin-bottom: 15px;
            color: #2c3e50;
        }
        
        pre {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            overflow: auto;
            font-size: 14px;
            max-height: 400px;
        }
        
        /* Additional styles for better form display */
        .skill-row-number {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #3498db;
            color: white;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }
        
        .array-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .array-item-header h4 {
            margin: 0;
            color: #2c3e50;
        }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1><i class="fas fa-cogs"></i> Portfolio Admin Panel</h1>
            <p>Edit your portfolio information easily</p>
        </div>
        
        <?php if ($message): ?>
            <?php echo $message; ?>
        <?php endif; ?>
        
        <div class="admin-nav">
            <a href="?tab=personal" class="nav-link <?php echo $current_tab === 'personal' ? 'active' : ''; ?>">
                <i class="fas fa-user"></i> Personal Info
            </a>
            <a href="?tab=social" class="nav-link <?php echo $current_tab === 'social' ? 'active' : ''; ?>">
                <i class="fas fa-share-alt"></i> Social Links
            </a>
            <a href="?tab=skills" class="nav-link <?php echo $current_tab === 'skills' ? 'active' : ''; ?>">
                <i class="fas fa-star"></i> Skills
            </a>
            <a href="?tab=projects" class="nav-link <?php echo $current_tab === 'projects' ? 'active' : ''; ?>">
                <i class="fas fa-briefcase"></i> Projects
            </a>
            <a href="?tab=preview" class="nav-link <?php echo $current_tab === 'preview' ? 'active' : ''; ?>">
                <i class="fas fa-eye"></i> Preview
            </a>
        </div>
        
        <div class="tab-content">
            <!-- Personal Info Tab -->
            <?php if ($current_tab === 'personal'): ?>
            <form method="POST">
                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Personal Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" id="first_name" name="first_name" 
                                   class="form-control" required 
                                   value="<?php echo htmlspecialchars($personal['first_name'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name" 
                                   class="form-control" required
                                   value="<?php echo htmlspecialchars($personal['last_name'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" 
                                   class="form-control" required
                                   value="<?php echo htmlspecialchars($personal['email'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="title">Professional Title</label>
                            <input type="text" id="title" name="title" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($personal['title'] ?? ''); ?>"
                                   placeholder="e.g., Web Developer">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Numbers (one per line)</label>
                        <textarea id="phone" name="phone" class="form-control" rows="3"><?php 
                            if (isset($personal['phone']) && is_array($personal['phone'])) {
                                echo htmlspecialchars(implode("\n", $personal['phone']));
                            } elseif (isset($personal['phone'])) {
                                echo htmlspecialchars($personal['phone']);
                            }
                        ?></textarea>
                        <small style="color: #6c757d;">Enter each phone number on a new line</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($personal['location'] ?? ''); ?>"
                               placeholder="e.g., Phnom Penh, Cambodia">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Professional Description</label>
                        <textarea id="description" name="description" 
                                  class="form-control" rows="4"
                                  placeholder="Write a short description about yourself"><?php 
                            echo htmlspecialchars($personal['description'] ?? ''); 
                        ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Availability Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="Available" <?php echo (($personal['status'] ?? '') == 'Available') ? 'selected' : ''; ?>>Available</option>
                            <option value="Busy" <?php echo (($personal['status'] ?? '') == 'Busy') ? 'selected' : ''; ?>>Busy</option>
                            <option value="Not Available" <?php echo (($personal['status'] ?? '') == 'Not Available') ? 'selected' : ''; ?>>Not Available</option>
                        </select>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <button type="submit" name="personal_info" value="1" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Personal Information
                    </button>
                    <a href="?tab=social" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> Next: Social Links
                    </a>
                </div>
            </form>
            <?php endif; ?>
            
            <!-- Social Links Tab -->
            <?php if ($current_tab === 'social'): ?>
            <form method="POST">
                <div class="form-section">
                    <h3><i class="fas fa-share-alt"></i> Social Media Links</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="github">
                                <i class="fab fa-github"></i> GitHub URL
                            </label>
                            <input type="url" id="github" name="github" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($social['github'] ?? ''); ?>"
                                   placeholder="https://github.com/yourusername">
                        </div>
                        
                        <div class="form-group">
                            <label for="linkedin">
                                <i class="fab fa-linkedin"></i> LinkedIn URL
                            </label>
                            <input type="url" id="linkedin" name="linkedin" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($social['linkedin'] ?? ''); ?>"
                                   placeholder="https://linkedin.com/in/yourusername">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="twitter">
                                <i class="fab fa-twitter"></i> Twitter URL
                            </label>
                            <input type="url" id="twitter" name="twitter" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($social['twitter'] ?? ''); ?>"
                                   placeholder="https://twitter.com/yourusername">
                        </div>
                        
                        <div class="form-group">
                            <label for="instagram">
                                <i class="fab fa-instagram"></i> Instagram URL
                            </label>
                            <input type="url" id="instagram" name="instagram" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($social['instagram'] ?? ''); ?>"
                                   placeholder="https://instagram.com/yourusername">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="facebook">
                            <i class="fab fa-facebook"></i> Facebook URL
                        </label>
                        <input type="url" id="facebook" name="facebook" 
                               class="form-control"
                               value="<?php echo htmlspecialchars($social['facebook'] ?? ''); ?>"
                               placeholder="https://facebook.com/yourusername">
                    </div>
                </div>
                
                <div class="action-buttons">
                    <button type="submit" name="social_info" value="1" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Social Links
                    </button>
                    <a href="?tab=personal" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back: Personal Info
                    </a>
                    <a href="?tab=skills" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> Next: Skills
                    </a>
                </div>
            </form>
            <?php endif; ?>
            
            <!-- Skills Tab - FIXED VERSION -->
            <?php if ($current_tab === 'skills'): ?>
            <form method="POST">
                <div class="form-section">
                    <h3><i class="fas fa-star"></i> Skills</h3>
                    <p>Add your technical skills with proficiency percentage (0-100%)</p>
                    
                    <div id="skills-container">
                        <?php if (!empty($skills)): ?>
                            <?php foreach ($skills as $index => $skill): ?>
                            <div class="array-item">
                                <div class="skill-row-number"><?php echo $index + 1; ?></div>
                                <div class="array-item-header">
                                    <h4>Skill #<?php echo $index + 1; ?></h4>
                                    <?php if (count($skills) > 1): ?>
                                    <button type="submit" name="remove_skill" value="<?php echo $index; ?>" 
                                            class="remove-btn" title="Remove this skill"
                                            onclick="return confirm('Remove this skill?')">
                                        <i class="fas fa-times"></i> Remove
                                    </button>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Skill Name *</label>
                                        <input type="text" name="skill_name[]" 
                                               class="form-control" required
                                               value="<?php echo htmlspecialchars($skill['name']); ?>"
                                               placeholder="e.g., HTML5">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Percentage (0-100) *</label>
                                        <input type="number" name="skill_percentage[]" 
                                               class="form-control" min="0" max="100" required
                                               value="<?php echo htmlspecialchars($skill['percentage']); ?>">
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>FontAwesome Icon Class *</label>
                                        <input type="text" name="skill_icon[]" 
                                               class="form-control" required
                                               value="<?php echo htmlspecialchars($skill['icon']); ?>"
                                               placeholder="e.g., fab fa-html5">
                                        <small style="color: #6c757d;">Example: fab fa-html5, fab fa-js, fas fa-code</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Description</label>
                                        <input type="text" name="skill_description[]" 
                                               class="form-control"
                                               value="<?php echo htmlspecialchars($skill['description'] ?? ''); ?>"
                                               placeholder="Short description">
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Default empty skill row -->
                            <div class="array-item">
                                <div class="skill-row-number">1</div>
                                <div class="array-item-header">
                                    <h4>Skill #1</h4>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Skill Name *</label>
                                        <input type="text" name="skill_name[]" 
                                               class="form-control" required
                                               placeholder="e.g., HTML5">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Percentage (0-100) *</label>
                                        <input type="number" name="skill_percentage[]" 
                                               class="form-control" min="0" max="100" required
                                               value="85">
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>FontAwesome Icon Class *</label>
                                        <input type="text" name="skill_icon[]" 
                                               class="form-control" required
                                               value="fab fa-html5"
                                               placeholder="e.g., fab fa-html5">
                                        <small style="color: #6c757d;">Example: fab fa-html5, fab fa-js, fas fa-code</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Description</label>
                                        <input type="text" name="skill_description[]" 
                                               class="form-control"
                                               placeholder="Short description">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="action-buttons">
                        <button type="submit" name="add_skill" value="1" class="btn btn-info">
                            <i class="fas fa-plus"></i> Add Another Skill
                        </button>
                        <button type="submit" name="skills_info" value="1" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save All Skills
                        </button>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <a href="?tab=social" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back: Social Links
                    </a>
                    <a href="?tab=projects" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> Next: Projects
                    </a>
                </div>
            </form>
            <?php endif; ?>
            
            <!-- Projects Tab - FIXED VERSION -->
            <?php if ($current_tab === 'projects'): ?>
            <form method="POST">
                <div class="form-section">
                    <h3><i class="fas fa-briefcase"></i> Projects</h3>
                    <p>Showcase your best work</p>
                    
                    <div id="projects-container">
                        <?php if (!empty($projects)): ?>
                            <?php foreach ($projects as $index => $project): ?>
                            <div class="array-item">
                                <div class="skill-row-number"><?php echo $index + 1; ?></div>
                                <div class="array-item-header">
                                    <h4>Project #<?php echo $index + 1; ?></h4>
                                    <?php if (count($projects) > 1): ?>
                                    <button type="submit" name="remove_project" value="<?php echo $index; ?>" 
                                            class="remove-btn" title="Remove this project"
                                            onclick="return confirm('Remove this project?')">
                                        <i class="fas fa-times"></i> Remove
                                    </button>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Project Title *</label>
                                        <input type="text" name="project_title[]" 
                                               class="form-control" required
                                               value="<?php echo htmlspecialchars($project['title']); ?>"
                                               placeholder="e.g., E-Commerce Website">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select name="project_category[]" class="form-control">
                                            <option value="web" <?php echo ($project['category'] == 'web') ? 'selected' : ''; ?>>Web Design</option>
                                            <option value="app" <?php echo ($project['category'] == 'app') ? 'selected' : ''; ?>>Web App</option>
                                            <option value="ui" <?php echo ($project['category'] == 'ui') ? 'selected' : ''; ?>>UI/UX</option>
                                            <option value="mobile" <?php echo ($project['category'] == 'mobile') ? 'selected' : ''; ?>>Mobile App</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="project_description[]" 
                                              class="form-control" rows="3"
                                              placeholder="Describe your project"><?php 
                                        echo htmlspecialchars($project['description']); 
                                    ?></textarea>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Technologies/Tags (comma separated)</label>
                                        <input type="text" name="project_tags[]" 
                                               class="form-control"
                                               value="<?php echo htmlspecialchars(is_array($project['tags']) ? implode(', ', $project['tags']) : ($project['tags'] ?? '')); ?>"
                                               placeholder="e.g., HTML, CSS, JavaScript">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Project URL</label>
                                        <input type="url" name="project_link[]" 
                                               class="form-control"
                                               value="<?php echo htmlspecialchars($project['link'] ?? ''); ?>"
                                               placeholder="https://example.com">
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Default empty project row -->
                            <div class="array-item">
                                <div class="skill-row-number">1</div>
                                <div class="array-item-header">
                                    <h4>Project #1</h4>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Project Title *</label>
                                        <input type="text" name="project_title[]" 
                                               class="form-control" required
                                               placeholder="e.g., E-Commerce Website">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select name="project_category[]" class="form-control">
                                            <option value="web">Web Design</option>
                                            <option value="app">Web App</option>
                                            <option value="ui">UI/UX</option>
                                            <option value="mobile">Mobile App</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="project_description[]" 
                                              class="form-control" rows="3"
                                              placeholder="Describe your project"></textarea>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Technologies/Tags (comma separated)</label>
                                        <input type="text" name="project_tags[]" 
                                               class="form-control"
                                               placeholder="e.g., HTML, CSS, JavaScript">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Project URL</label>
                                        <input type="url" name="project_link[]" 
                                               class="form-control"
                                               placeholder="https://example.com">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="action-buttons">
                        <button type="submit" name="add_project" value="1" class="btn btn-info">
                            <i class="fas fa-plus"></i> Add Another Project
                        </button>
                        <button type="submit" name="projects_info" value="1" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save All Projects
                        </button>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <a href="?tab=skills" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back: Skills
                    </a>
                    <a href="?tab=preview" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> Next: Preview
                    </a>
                </div>
            </form>
            <?php endif; ?>
            
            <!-- Preview Tab -->
            <?php if ($current_tab === 'preview'): ?>
            <div class="form-section">
                <h3><i class="fas fa-eye"></i> Data Preview</h3>
                <p>Your portfolio data is stored in <code>data/person.json</code></p>
                
                <div class="preview-box">
                    <h4>Current JSON Data:</h4>
                    <pre><?php echo htmlspecialchars(json_encode($person->getAllData(), JSON_PRETTY_PRINT)); ?></pre>
                </div>
                
                <div class="action-buttons">
                    <a href="index.php" target="_blank" class="btn btn-primary">
                        <i class="fas fa-external-link-alt"></i> View Portfolio
                    </a>
                    <a href="?tab=projects" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back: Projects
                    </a>
                    <a href="?tab=personal" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Go to Start
                    </a>
                </div>
                
                <div class="action-buttons" style="margin-top: 20px;">
                    <form method="POST" onsubmit="return confirm('Are you sure you want to reset ALL data? This cannot be undone!');">
                        <button type="submit" name="reset_data" value="1" class="btn btn-danger">
                            <i class="fas fa-redo"></i> Reset All Data to Defaults
                        </button>
                    </form>
                </div>
                
                <div class="preview-box" style="margin-top: 30px;">
                    <h4>Quick Links:</h4>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                        <a href="?tab=personal" class="btn" style="background: #3498db; color: white;">Personal Info</a>
                        <a href="?tab=social" class="btn" style="background: #2ecc71; color: white;">Social Links</a>
                        <a href="?tab=skills" class="btn" style="background: #f39c12; color: white;">Skills</a>
                        <a href="?tab=projects" class="btn" style="background: #9b59b6; color: white;">Projects</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div style="padding: 20px; text-align: center; color: #6c757d; border-top: 1px solid #dee2e6;">
            <p>Portfolio Admin Panel &copy; <?php echo date('Y'); ?></p>
            <p>Data stored in: <?php echo realpath('data/person.json') ?: 'data/person.json'; ?></p>
            <p><a href="?debug=1" style="color: #3498db;">Debug Mode</a></p>
        </div>
    </div>
    
    <!-- Simple PHP Debug Info -->
    <?php if (isset($_GET['debug'])): ?>
    <div style="background: #f8f9fa; padding: 20px; margin: 20px auto; max-width: 1200px; border-radius: 5px;">
        <h3>PHP Debug Info:</h3>
        <pre>POST Data: <?php print_r($_POST); ?></pre>
        <pre>GET Data: <?php print_r($_GET); ?></pre>
        <pre>Current Tab: <?php echo $current_tab; ?></pre>
        <pre>Skills Count: <?php echo count($skills); ?></pre>
        <pre>Projects Count: <?php echo count($projects); ?></pre>
        <pre>JSON File Exists: <?php echo file_exists('data/person.json') ? 'Yes' : 'No'; ?></pre>
    </div>
    <?php endif; ?>
</body>
</html>