<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/scheduled_class.class.php');
require_once(__DIR__ . '/../database/enrollment.class.php'); // Necessário para as reservas

$db = getDatabaseConnection();
$all_classes = ScheduledClass::getUpcomingClasses($db);

$userBookedIds = [];
if (isset($_SESSION['user_id'])) {
    $userBookedIds = Enrollment::getUserBookedClassIds($db, (int)$_SESSION['user_id']);
}

$activity = $_GET['activity'] ?? 'All Classes';
$instructor = $_GET['instructor'] ?? 'Any Instructor';
$day = $_GET['day'] ?? 'Any Day';

$filtered = array_filter($all_classes, function ($c) use ($activity, $instructor, $day) {
    $match_activity = ($activity === 'All Classes' || $c->gymClass->name === $activity);
    $match_instructor = ($instructor === 'Any Instructor' || $c->trainer_name === $instructor);
    $match_day = ($day === 'Any Day' || date('l', strtotime($c->start_time)) === $day);
    return $match_activity && $match_instructor && $match_day;
});

$result = [];
foreach ($filtered as $c) {
    $start = strtotime($c->start_time);
    $end = strtotime($c->end_time);
    $result[] = [
        'id' => $c->id,
        'name' => $c->gymClass->name,
        'category' => $c->gymClass->category ?? 'Cardio',
        'image_url' => ltrim($c->gymClass->image_url, '/'),
        'trainer_name' => $c->trainer_name,
        'day' => date('l', $start),
        'date_display' => date('D, M d', $start),
        'hour' => date('H:i', $start),
        'duration' => round(($end - $start) / 60),
        'capacity' => $c->capacity,
        'current_enrolled' => $c->current_enrolled,
        'is_enrolled' => in_array($c->id, $userBookedIds)
    ];
}

header('Content-Type: application/json');
echo json_encode(array_values($result));
