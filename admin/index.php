<?php
// Start session and check auth
require_once('includes/auth.php');
require_once('includes/functions.php');
require_once(__DIR__.'/../models/Person.php');

$person = new Person();

$getAllData = $person -> loadData();

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logout();
}

// Require authentication
requireAuth();

// Determine current tab
$currentTab = getCurrentTab();

// Include action files based on tab
$message = '';
switch ($currentTab) {
    case 'personal':
        require_once('actions/personal.php');
        $view = 'personal';
        break;
    case 'social':
        require_once('actions/social.php');
        $view = 'social';
        break;
    case 'skills':
        require_once('actions/skills.php');
        $view = 'skills';
        break;
    case 'projects':
        require_once('actions/projects.php');
        $view = 'projects';
        break;
    case 'preview':
        $person ;
        $view = 'preview';
        break;
    default:
        $view = 'personal';
        require_once('actions/personal.php');
}

// Include header
require_once('includes/header.php');

// Include the current view
if (file_exists("views/{$view}.php")) {
    require_once("views/{$view}.php");
} else {
    echo '<div class="alert error">View not found: ' . $view . '</div>';
}

// Include footer
require_once('includes/footer.php');
?>