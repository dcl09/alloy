<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../templates/components/classes_card.php');
require_once(__DIR__ . '/../../../templates/components/equipment_card.php');
require_once(__DIR__ . '/../../../database/connection.db.php');
require_once(__DIR__ . '/../../../database/scheduled_class.class.php');
require_once(__DIR__ . '/../../../database/enrollment.class.php');
require_once(__DIR__ . '/../../../database/equipment.class.php');
require_once(__DIR__ . '/../../../database/equipment_reservation.class.php');

class MyBookingsController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'My Bookings';
        $subtitle = 'Your Upcoming Sessions';

        date_default_timezone_set('Europe/Lisbon');
        $current_time = date('Y-m-d H:i:s');

        EquipmentReservation::deleteExpired($db, $current_time);

        $my_classes = ScheduledClass::getEnrolledClassesByUser($db, $user->id);

        $my_booked_ids = array_map(function ($class) {
            return $class->id;
        }, $my_classes);

        $my_reservations = EquipmentReservation::getUserReservationsDetails($db, (int)$user->id);
        $all_equipment = Equipment::getAll($db);

        $reserved_equipment = [];
        foreach ($all_equipment as $eq) {
            if (array_key_exists($eq->id, $my_reservations)) {
                $reserved_equipment[] = $eq;
            }
        }

        $currently_in_use_ids = EquipmentReservation::getCurrentlyInUseEquipmentIds($db, $current_time);

        return [$title, $subtitle, $my_classes, $my_booked_ids, $reserved_equipment, $my_reservations, $currently_in_use_ids];
    }
}
