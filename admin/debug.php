<?php
// session_start();
require_once('includes/functions.php');
require_once('includes/auth.php');

echo "<h1>Debug Info</h1>";

// Check if logged in
echo "<h3>Session Status:</h3>";
echo "Logged in: " . (isLoggedIn() ? 'YES' : 'NO') . "<br>";
echo "Session data: ";
print_r($_SESSION);

// Check Person class
echo "<h3>Person Class:</h3>";
$person = loadPerson();
echo "Person class loaded: " . (get_class($person)) . "<br>";
echo "Data file exists: " . (file_exists('../../data/person.json') ? 'YES' : 'NO') . "<br>";

// Check personal data
echo "<h3>Personal Data:</h3>";
$personal = $person->get('personal', []);
print_r($personal);

// Check if views exist
echo "<h3>View Files:</h3>";
$views = ['personal', 'social', 'skills', 'projects', 'preview'];
foreach ($views as $view) {
    $path = "views/{$view}.php";
    echo "$path: " . (file_exists($path) ? 'EXISTS' : 'MISSING') . "<br>";
}
?>