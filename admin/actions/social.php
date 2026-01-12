<?php
require_once(__DIR__.'/../includes/functions.php');
require_once(__DIR__.'/../includes/auth.php');
require_once(__DIR__.'/../../models/Person.php');
requireAuth();

$person = new Person();
$message = '';

$social = $person->get('social');


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['social_info'])) {
    $socialData = [
        'github' => sanitize($_POST['github'] ?? ''),
        'linkedin' => sanitize($_POST['linkedin'] ?? ''),
        'twitter' => sanitize($_POST['twitter'] ?? ''),
        'instagram' => sanitize($_POST['instagram'] ?? ''),
        'facebook' => sanitize($_POST['facebook'] ?? ''),
        'youtube' => sanitize($_POST['youtube'] ?? ''),
        'dribbble' => sanitize($_POST['dribbble'] ?? ''),
        'behance' => sanitize($_POST['behance'] ?? ''),
        'codepen' => sanitize($_POST['codepen'] ?? ''),
        'gitlab' => sanitize($_POST['gitlab'] ?? ''),
        'stackoverflow' => sanitize($_POST['stackoverflow'] ?? ''),
        'medium' => sanitize($_POST['medium'] ?? ''),
        'whatsapp' => sanitize($_POST['whatsapp'] ?? ''),
        'telegram' => sanitize($_POST['telegram'] ?? ''),
        'skype' => sanitize($_POST['skype'] ?? '')
    ];
    
    $person->set('social', $socialData);
    $message = showMessage('success', 'Social links saved successfully!');
}

$social = $person->get('social', []);
?>