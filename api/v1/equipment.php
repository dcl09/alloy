<?php

declare(strict_types=1);

date_default_timezone_set('Europe/Lisbon');

require_once __DIR__ . '/../../database/connection.db.php';
require_once __DIR__ . '/../../database/equipment.class.php';
require_once __DIR__ . '/../../database/equipment_reservation.class.php';

 $db          = getDatabaseConnection();
 $current_time = date('Y-m-d H:i:s');
 $in_use_ids  = EquipmentReservation::getCurrentlyInUseEquipmentIds($db, $current_time);

function resolve_status(Equipment $e, array $in_use_ids): string
{
    if ($e->status === 'Maintenance') return 'Maintenance';
    if (in_array($e->id, $in_use_ids)) return 'In Use';
    return 'Available';
}

function serialize_equipment(Equipment $e, array $in_use_ids): array
{
    return [
        'id'         => $e->id,
        'identifier' => $e->identifier,
        'category'   => $e->category_name,
        'status'     => resolve_status($e, $in_use_ids),
        'image_url'  => '/' . ltrim($e->image_url, '/'),
    ];
}

if ($id !== null) {
    $all = Equipment::getAll($db);
    $match = null;

    foreach ($all as $e) {
        if ($e->id === $id) {
            $match = $e;
            break;
        }
    }

    if ($match === null) {
        http_response_code(404);
        echo json_encode(['error' => 'Equipment not found']);
        exit();
    }

    echo json_encode(serialize_equipment($match, $in_use_ids));
    exit();
}

 $category_filter = $_GET['category'] ?? null;
 $status_filter   = $_GET['status'] ?? null;

 $all = Equipment::getAll($db);

 $filtered = array_values(array_filter($all, function (Equipment $e) use ($category_filter, $status_filter, $in_use_ids) {
    if ($category_filter && strcasecmp($e->category_name, $category_filter) !== 0) return false;
    if ($status_filter && strcasecmp(resolve_status($e, $in_use_ids), $status_filter) !== 0) return false;
    return true;
}));

echo json_encode([
    'total'     => count($filtered),
    'equipment' => array_map(fn($e) => serialize_equipment($e, $in_use_ids), $filtered),
]);