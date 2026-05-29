<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/templates/common.php');
require_once(__DIR__ . '/templates/public/classes.php');
require_once(__DIR__ . '/templates/components/filter.php');
require_once(__DIR__ . '/templates/components/classes_card.php');
require_once(__DIR__ . '/database/connection.db.php');
require_once(__DIR__ . '/database/scheduled_class.class.php');
require_once(__DIR__ . '/database/user.class.php');

$db = getDatabaseConnection();

$all_gym_classes = ScheduledClass::getUpcomingClasses($db);
$trainers_names = User::getNamesTrainers($db);

$activities_options = ["All Classes"];
foreach ($all_gym_classes as $scheduled_class) {
    if (!in_array($scheduled_class->gymClass->name, $activities_options)) {
        $activities_options[] = $scheduled_class->gymClass->name;
    }
}

$instructors_options = ["Any Instructor"];
foreach ($trainers_names as $row) {
    $instructors_options[] = $row['trainer_name'];
}

$days = ['Any Day', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

$filter_items = [
    [
        'label' => 'Activity',
        'name' => 'activity',
        'options' => $activities_options
    ],
    [
        'label' => 'Instructor',
        'name' => 'instructor',
        'options' => $instructors_options
    ],
    [
        'label' => 'Day of the Week',
        'name' => 'day',
        'options' => $days
    ]
];

output_header('Classes', 'classes', ['/css/pages/classes.css'], ['/js/classes.js']);
output_classes_header();
output_filter($filter_items);
output_classes_cards($all_gym_classes);
echo '</main>';
output_footer();
