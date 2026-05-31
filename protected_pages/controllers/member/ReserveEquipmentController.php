<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../templates/components/filter.php');
require_once(__DIR__ . '/../../../templates/components/equipment_card.php');
require_once(__DIR__ . '/../../../database/connection.db.php');
require_once(__DIR__ . '/../../../database/equipment.class.php');
require_once(__DIR__ . '/../../../database/equipment_reservation.class.php');

class ReserveEquipmentController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Reserve Equipment';
        $subtitle = 'Available Machines';

        date_default_timezone_set('Europe/Lisbon');
        $current_time = date('Y-m-d H:i:s');

        EquipmentReservation::deleteExpired($db, $current_time);

        $all_equipment = Equipment::getAll($db);
        $categories = Equipment::getCategories($db);

        $category_options = ["All Categories"];
        foreach ($categories as $cat) {
            $category_options[] = $cat;
        }

        $status_options = ['Any Status', 'Available', 'In Use', 'Maintenance'];

        $filter_items = [
            [
                'label' => 'Category',
                'name' => 'category',
                'options' => $category_options
            ],
            [
                'label' => 'Status',
                'name' => 'status',
                'options' => $status_options
            ]
        ];

        $my_reservations = EquipmentReservation::getUserReservationsDetails($db, (int)$user->id);
        $currently_in_use_ids = EquipmentReservation::getCurrentlyInUseEquipmentIds($db, $current_time);

        return [$filter_items, $title, $subtitle, $all_equipment, $my_reservations, $currently_in_use_ids];
    }
}
