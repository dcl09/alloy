<?php

declare(strict_types=1);

require_once __DIR__ . '/../../database/connection.db.php';
require_once __DIR__ . '/../../database/scheduled_class.class.php';

 $db = getDatabaseConnection();

if ($id !== null) {
    $all = ScheduledClass::getUpcomingClasses($db);
    $match = null;

    foreach ($all as $c) {
        if ($c->id === $id) {
            $match = $c;
            break;
        }
    }

    if ($match === null) {
        http_response_code(404);
        echo json_encode(['error' => 'Class not found']);
        exit();
    }

    $start = strtotime($match->start_time);
    $end   = strtotime($match->end_time);

    echo json_encode([
        'id'              => $match->id,
        'name'            => $match->gymClass->name,
        'category'        => $match->gymClass->category ?? null,
        'description'     => $match->gymClass->description ?? null,
        'image_url'       => '/' . ltrim($match->gymClass->image_url, '/'),
        'trainer_name'    => $match->trainer_name,
        'start_time'      => $match->start_time,
        'end_time'        => $match->end_time,
        'day'             => date('l', $start),
        'hour'            => date('H:i', $start),
        'duration_min'    => (int)round(($end - $start) / 60),
        'capacity'        => $match->capacity,
        'enrolled'        => $match->current_enrolled,
        'spots_available' => max(0, $match->capacity - $match->current_enrolled),
        'status'          => $match->status,
    ]);
    exit();
}

 $activity   = $_GET['activity'] ?? null;
 $instructor = $_GET['instructor'] ?? null;
 $day        = $_GET['day'] ?? null;
 $category   = $_GET['category'] ?? null;

 $all = ScheduledClass::getUpcomingClasses($db);

 $filtered = array_values(array_filter($all, function ($c) use ($activity, $instructor, $day, $category) {
    if ($activity && $c->gymClass->name !== $activity) return false;
    if ($instructor && $c->trainer_name !== $instructor) return false;
    if ($day && date('l', strtotime($c->start_time)) !== $day) return false;
    if ($category && ($c->gymClass->category ?? '') !== $category) return false;
    return true;
}));

 $result = array_map(function ($c) {
    $start = strtotime($c->start_time);
    $end   = strtotime($c->end_time);

    return [
        'id'              => $c->id,
        'name'            => $c->gymClass->name,
        'category'        => $c->gymClass->category ?? null,
        'image_url'       => '/' . ltrim($c->gymClass->image_url, '/'),
        'trainer_name'    => $c->trainer_name,
        'start_time'      => $c->start_time,
        'day'             => date('l', $start),
        'hour'            => date('H:i', $start),
        'duration_min'    => (int)round(($end - $start) / 60),
        'capacity'        => $c->capacity,
        'enrolled'        => $c->current_enrolled,
        'spots_available' => max(0, $c->capacity - $c->current_enrolled),
        'status'          => $c->status,
    ];
}, $filtered);

echo json_encode([
    'total'   => count($result),
    'classes' => $result,
]);