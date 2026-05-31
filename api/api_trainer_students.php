<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/scheduled_class.class.php');
require_once(__DIR__ . '/../database/user.class.php');

 $db = getDatabaseConnection();
 $user = User::getById($db, (int)$_SESSION['user_id']);

if (!$user || $user->role !== 'Trainer') {
    http_response_code(403);
    exit();
}

$all_classes = ScheduledClass::getByTrainerWithEnrollments($db, $user->id, $user->getFullName());
$selected_class = $_GET['class'] ?? 'All My Classes';
$selected_day = $_GET['day'] ?? 'Any Day';
$filtered_classes = $all_classes;

if ($selected_class !== 'All My Classes') {
    $filtered_classes = array_filter($filtered_classes, fn($c) => $c->gymClass->name === $selected_class);
}

if ($selected_day !== 'Any Day') {
    $filtered_classes = array_filter($filtered_classes, function($c) use ($selected_day) {
        return date('l', strtotime($c->start_time)) === $selected_day;
    });
}

$filtered_classes = array_values($filtered_classes);

$result = [];
foreach ($filtered_classes as $class) {
    $studentCount = count($class->students);
    $start = strtotime($class->start_time);
    $end = strtotime($class->end_time);

    $result[] = [
        'id' => $class->id,
        'class_name' => $class->gymClass->name,
        'category' => $class->gymClass->category,
        'start_time' => $class->start_time, 
        'end_time' => $class->end_time,
        'date_formatted' => date('F jS Y', $start),
        'time_range' => date('H:i', $start) . ' - ' . date('H:i', $end),
        'day_name' => date('l', $start),
        'student_count' => $studentCount,
        'students' => $class->students
    ];
}

header('Content-Type: application/json');
echo json_encode($result);