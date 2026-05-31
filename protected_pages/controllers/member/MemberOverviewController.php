<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../database/connection.db.php');
require_once(__DIR__ . '/../../../database/scheduled_class.class.php');
require_once(__DIR__ . '/../../../database/enrollment.class.php');
require_once(__DIR__ . '/../../../database/equipment.class.php');

class MemberOverviewController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Overview';
        $subtitle = 'General Information';
        
        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        $allEnrolled = ScheduledClass::getEnrolledClassesByUser($db, $user->id);
        
        $myUpcomingClasses = [];
        $agoraTimestamp = time();

        foreach ($allEnrolled as $class) {
            if (strtotime($class->start_time) >= $agoraTimestamp) {
                $myUpcomingClasses[] = $class;
            }
        }

        $allEquipment = Equipment::getAll($db);      
        $reservedEquipmentIds = [];

        $agoraString = date('Y-m-d H:i:s');
        
        try {
            $queryRes = "SELECT equipment_id FROM Equipment_Reservation WHERE datetime(start_time) <= datetime(?) AND datetime(end_time) >= datetime(?)";
            $stmtRes = $db->prepare($queryRes);
            $stmtRes->execute([$agoraString, $agoraString]);
            
            $reservedEquipmentIds = $stmtRes->fetchAll(PDO::FETCH_COLUMN) ?: [];
            $reservedEquipmentIds = array_map('intval', $reservedEquipmentIds);
        } catch (PDOException $e) {
            $reservedEquipmentIds = [];
        }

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
                $isOccupiedNow = in_array((int)$item->id, $reservedEquipmentIds) || $item->status === 'In Use';
                
                if ($item->status === 'Available' && !$isOccupiedNow) {
                    $machineStats[$key]['avail']++;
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
        } catch (PDOException $e) {}

        return [$user, $successMessage, $title, $subtitle, $myUpcomingClasses, $machineStats, $has_open_tickets];
    }
}