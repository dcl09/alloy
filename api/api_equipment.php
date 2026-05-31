<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/equipment.class.php');
require_once(__DIR__ . '/../database/equipment_reservation.class.php');

$db = getDatabaseConnection();
$all_equipment = Equipment::getAll($db);

$userReservations = [];
$currentlyInUseIds = [];

if (isset($_SESSION['user_id'])) {
    date_default_timezone_set('Europe/Lisbon');
    $current_time = date('Y-m-d H:i:s');

    EquipmentReservation::deleteExpired($db, $current_time);

    $userReservations = EquipmentReservation::getUserReservationsDetails($db, (int)$_SESSION['user_id']);
    $currentlyInUseIds = EquipmentReservation::getCurrentlyInUseEquipmentIds($db, $current_time);
}

$category = $_GET['category'] ?? 'All Categories';
$status = $_GET['status'] ?? 'Any Status';

$filtered = array_filter($all_equipment, function ($e) use ($category, $status, $currentlyInUseIds) {
    $is_in_use = in_array($e->id, $currentlyInUseIds);

    $match_category = ($category === 'All Categories' || $e->category_name === $category);

    $match_status = true;
    if ($status === 'Available') {
        $match_status = ($e->status === 'Available' && !$is_in_use);
    } elseif ($status === 'In Use') {
        $match_status = ($e->status === 'Available' && $is_in_use);
    } elseif ($status === 'Maintenance') {
        $match_status = ($e->status === 'Maintenance');
    }

    return $match_category && $match_status;
});

$result = [];
foreach ($filtered as $e) {
    $res_data = $userReservations[$e->id] ?? null;

    $result[] = [
        'id' => $e->id,
        'category_name' => $e->category_name,
        'identifier' => $e->identifier,
        'status' => $e->status,
        'image_url' => ltrim($e->image_url, '/'),
        'is_reserved' => $res_data !== null,
        'reservation_start' => $res_data['start_time'] ?? null,
        'reservation_end' => $res_data['end_time'] ?? null,
        'is_currently_in_use' => in_array($e->id, $currentlyInUseIds)
    ];
}

header('Content-Type: application/json');
echo json_encode(array_values($result));
