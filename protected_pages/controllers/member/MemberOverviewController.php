<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../database/connection.db.php');
require_once(__DIR__ . '/../../../database/scheduled_class.class.php');
require_once(__DIR__ . '/../../../database/enrollment.class.php');
require_once(__DIR__ . '/../../../database/equipment.class.php');
require_once(__DIR__ . '/../../../database/equipment_reservation.class.php');
require_once(__DIR__ . '/../../../database/plan.class.php');

class MemberOverviewController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Overview';
        $subtitle = 'Welcome back, ' . htmlspecialchars($user->firstName) . '!';

        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        date_default_timezone_set('Europe/Lisbon');
        $current_time = date('Y-m-d H:i:s');
        $agoraTimestamp = time();

        $allEnrolled = ScheduledClass::getEnrolledClassesByUser($db, $user->id);
        $myUpcomingClasses = [];
        $nextClass = null;

        foreach ($allEnrolled as $class) {
            if (strtotime($class->end_time) >= $agoraTimestamp) {
                $myUpcomingClasses[] = $class;

                if ($nextClass === null && strtotime($class->start_time) >= $agoraTimestamp) {
                    $nextClass = $class;
                }
            }
        }

        if ($nextClass === null && count($myUpcomingClasses) > 0) {
            $nextClass = $myUpcomingClasses[0];
        }

        $allEquipment = Equipment::getAll($db);
        $reservedEquipmentIds = EquipmentReservation::getCurrentlyInUseEquipmentIds($db, $current_time);

        $machineStats = [
            'treadmills' => ['avail' => 0, 'total' => 0],
            'bikes'      => ['avail' => 0, 'total' => 0],
            'benches'    => ['avail' => 0, 'total' => 0]
        ];

        foreach ($allEquipment as $item) {
            $name = strtolower($item->identifier);
            $key = null;

            if (strpos($name, 'treadmill') !== false || strpos($name, 'elliptical') !== false) {
                $key = 'treadmills';
            } elseif (strpos($name, 'bike') !== false || strpos($name, 'cycl') !== false) {
                $key = 'bikes';
            } elseif (strpos($name, 'bench') !== false || strpos($name, 'press') !== false) {
                $key = 'benches';
            }

            if ($key) {
                $machineStats[$key]['total']++;
                $isOccupiedNow = in_array((int)$item->id, $reservedEquipmentIds) || $item->status === 'In Use' || $item->status === 'Maintenance';

                if ($item->status === 'Available' && !$isOccupiedNow) {
                    $machineStats[$key]['avail']++;
                }
            }
        }

        $my_reservations = EquipmentReservation::getUserReservationsDetails($db, (int)$user->id);
        $activeReservationsCount = 0;
        foreach ($my_reservations as $eq_id => $res) {
            if (strtotime($res['end_time']) > $agoraTimestamp) {
                $activeReservationsCount++;
            }
        }

        $planName = 'No Plan';
        if ($user->plan_id) {
            $plans = Plan::getAll($db);
            foreach ($plans as $p) {
                if ($p['id'] === $user->plan_id) {
                    $planName = $p['name'];
                    break;
                }
            }
        }

        $has_open_tickets = false;
        try {
            $stmt = $db->prepare("SELECT COUNT(*) FROM Dispute WHERE user_id = ? AND status = 'Open'");
            $stmt->execute([$user->id]);
            $count = $stmt->fetchColumn();
            if ($count > 0) {
                $has_open_tickets = true;
            }
        } catch (PDOException $e) {
        }

        return [$user, $successMessage, $title, $subtitle, $myUpcomingClasses, $nextClass, $machineStats, $activeReservationsCount, $planName, $has_open_tickets];
    }
}
