<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/equipment.class.php');
require_once(__DIR__ . '/../database/equipment_reservation.class.php');

$db = getDatabaseConnection();

$currentlyInUseIds = [];
if (isset($_SESSION['user_id'])) {
    date_default_timezone_set('Europe/Lisbon');
    $current_time = date('Y-m-d H:i:s');
    $currentlyInUseIds = EquipmentReservation::getCurrentlyInUseEquipmentIds($db, $current_time);
}

$all_equipment = Equipment::getAll($db);

$stats = [
    'treadmills' => ['avail' => 0, 'total' => 0],
    'bikes'      => ['avail' => 0, 'total' => 0],
    'benches'    => ['avail' => 0, 'total' => 0],
];

foreach ($all_equipment as $e) {
    $cat = strtolower($e->category_name);
    $key = null;
    
    if (strpos($cat, 'treadmill') !== false) $key = 'treadmills';
    elseif (strpos($cat, 'bike') !== false || strpos($cat, 'cycling') !== false) $key = 'bikes';
    elseif (strpos($cat, 'bench') !== false) $key = 'benches';

    if ($key) {
        $stats[$key]['total']++;
        $is_in_use = in_array($e->id, $currentlyInUseIds);
        
        if ($e->status === 'Available' && !$is_in_use) {
            $stats[$key]['avail']++;
        }
    }
}

$result = [
    'treadmills' => $stats['treadmills']['avail'] . ' / ' . $stats['treadmills']['total'] . ' Available',
    'bikes'      => $stats['bikes']['avail'] . ' / ' . $stats['bikes']['total'] . ' Available',
    'benches'    => $stats['benches']['avail'] . ' / ' . $stats['benches']['total'] . ' Available'
];

header('Content-Type: application/json');
echo json_encode($result);