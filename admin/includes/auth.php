<?php
session_start();

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
}

// Redirect to login if not authenticated
function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: ../auth/login.php');
        exit;
    }
}

// Simple authentication (replace with your method)
$allowedUsers = [
    'admin' => password_hash('admin123', PASSWORD_DEFAULT)
];

function authenticate($username, $password) {
    global $allowedUsers;
    
    if (isset($allowedUsers[$username]) && 
        password_verify($password, $allowedUsers[$username])) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        return true;
    }
    return false;
}

// Logout function
function logout() {
    session_destroy();
    header('Location: ../auth/login.php');
    exit;
}
?>