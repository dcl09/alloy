<?php

declare(strict_types=1);

session_start();

require_once(__DIR__ . '/templates/common.php');
require_once(__DIR__ . '/templates/public/trainers.php');
require_once(__DIR__ . '/templates/components/trainers_card.php');
require_once(__DIR__ . '/database/connection.db.php');
require_once(__DIR__ . '/database/user.class.php');

$db = getDatabaseConnection();
$all_users = User::getAll($db);
$trainers_list = array_filter($all_users, function($user) {
   return $user->role === 'Trainer';
});

$trainers_list = array_values($trainers_list);

output_header('Trainers', 'trainers', ['/css/pages/classes.css']);
output_trainers_header();
output_trainers_cards($trainers_list);
output_footer();