<?php
require_once(__DIR__ . '/../includes/functions.php');
require_once(__DIR__ . '/../includes/auth.php');
require_once(__DIR__.'/../../models/Person.php');

requireAuth();

$person = new Person();
$skills = $person->get('skills');
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['skills_info'])) {
        $skills = [];
        if (isset($_POST['skill_name']) && is_array($_POST['skill_name'])) {
            foreach ($_POST['skill_name'] as $index => $skillName) {
                if (!empty(trim($skillName))) {
                    $skills[] = [
                        'name' => sanitize($skillName),
                        'percentage' => min(100, max(0, (int) ($_POST['skill_percentage'][$index] ?? 0))),
                        'icon' => sanitize($_POST['skill_icon'][$index] ?? 'fas fa-code'),
                        'description' => sanitize($_POST['skill_description'][$index] ?? ''),
                        'color' => sanitize($_POST['skill_color'][$index] ?? '#3498db'),
                        'category' => sanitize($_POST['skill_category'][$index] ?? 'technical')
                    ];
                }
            }
        }

        $person->set('skills', $skills);
        $message = showMessage('success', 'Skills saved successfully! (' . count($skills) . ' skills)');

    } elseif (isset($_POST['add_skill'])) {
        $skills = $person->get('skills', []);
        $skills[] = [
            'name' => '',
            'percentage' => 80,
            'icon' => 'fas fa-code',
            'description' => '',
            'color' => '#3498db',
            'category' => 'technical'
        ];
        $person->set('skills', $skills);
        $message = showMessage('info', 'New skill form added. Fill in the details and save.');

    } elseif (isset($_POST['remove_skill'])) {
        $skillIndex = (int) $_POST['remove_skill'];
        $skills = $person->get('skills', []);

        if (isset($skills[$skillIndex])) {
            array_splice($skills, $skillIndex, 1);
            $person->set('skills', $skills);
            $message = showMessage('success', 'Skill removed successfully!');
        }
    }
}

$skills = $person->get('skills');
$skillCategories = [
    'technical' => 'Technical Skills',
    'design' => 'Design Skills',
    'soft' => 'Soft Skills',
    'language' => 'Languages',
    'tool' => 'Tools & Software'
];

$iconSuggestions = [
    'fab fa-html5',
    'fab fa-css3-alt',
    'fab fa-js',
    'fab fa-react',
    'fab fa-vuejs',
    'fab fa-angular',
    'fab fa-node-js',
    'fab fa-php',
    'fab fa-laravel',
    'fab fa-python',
    'fab fa-java',
    'fab fa-git',
    'fab fa-github',
    'fab fa-docker',
    'fab fa-aws',
    'fas fa-database',
    'fas fa-server',
    'fas fa-code',
    'fas fa-mobile-alt',
    'fas fa-paint-brush',
    'fas fa-palette',
    'fab fa-figma',
    'fab fa-adobe',
    'fas fa-language',
    'fas fa-comments',
    'fas fa-users',
    'fas fa-lightbulb',
    'fas fa-chart-line',
    'fas fa-cogs',
    'fas fa-tools'
];
?>