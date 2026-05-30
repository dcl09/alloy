<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/templates/common.php');
require_once(__DIR__ . '/templates/public/trainers.php');
require_once(__DIR__ . '/templates/components/trainers_card.php');
require_once(__DIR__ . '/database/connection.db.php');
require_once(__DIR__ . '/database/user.class.php');
require_once(__DIR__ . '/database/scheduled_class.class.php');

 $db = getDatabaseConnection();

// Get all trainers with their IDs to fetch specific class schedules
 $all_users = User::getAll($db);
 $trainers_list = [];

foreach ($all_users as $user) {
    if ($user->role === 'Trainer') {
        // Fetch upcoming classes for this specific trainer
        $all_classes = ScheduledClass::getByTrainerWithEnrollments($db, $user->id, $user->getFullName());
        
        // Filter for future classes only and sort by date
        $upcoming_classes = array_filter($all_classes, function($c) {
            return strtotime($c->start_time) > time();
        });
        
        usort($upcoming_classes, function($a, $b) {
            return strtotime($a->start_time) - strtotime($b->start_time);
        });

        // Prepare data structure for the view
        $trainers_list[] = [
            'trainer_name' => $user->getFullName(),
            'trainer_bio' => $user->bio ?? 'Certified Professional Trainer.',
            'upcoming_classes' => array_slice($upcoming_classes, 0, 2) // Limit to next 2 classes
        ];
    }
}

output_header('Trainers', 'trainers', ['/css/pages/classes.css']);
output_trainers_header();
output_trainers_cards($trainers_list);
output_footer();