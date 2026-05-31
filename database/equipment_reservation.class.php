<?php

declare(strict_types=1);

class EquipmentReservation
{
    public int $id;
    public int $user_id;
    public int $equipment_id;
    public string $start_time;
    public string $end_time;

    public function __construct(int $id, int $user_id, int $equipment_id, string $start_time, string $end_time)
    {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->equipment_id = $equipment_id;
        $this->start_time = $start_time;
        $this->end_time = $end_time;
    }

    public static function getUserReservedEquipmentIds(PDO $db, int $user_id): array
    {
        $stmt = $db->prepare('SELECT equipment_id FROM Equipment_Reservation WHERE user_id = ?');
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function getUserReservationsDetails(PDO $db, int $user_id): array
    {
        $stmt = $db->prepare('SELECT equipment_id, start_time, end_time FROM Equipment_Reservation WHERE user_id = ? ORDER BY DATETIME(start_time) ASC');
        $stmt->execute([$user_id]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $map = [];
        foreach ($results as $row) {
            if (!isset($map[$row['equipment_id']])) {
                $map[$row['equipment_id']] = [
                    'start_time' => $row['start_time'],
                    'end_time' => $row['end_time']
                ];
            }
        }
        return $map;
    }

    public static function getCurrentlyInUseEquipmentIds(PDO $db, string $current_time): array
    {
        $stmt = $db->prepare('SELECT DISTINCT equipment_id FROM Equipment_Reservation WHERE DATETIME(?) BETWEEN DATETIME(start_time) AND DATETIME(end_time)');
        $stmt->execute([$current_time]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function isEquipmentAvailable(PDO $db, int $equipment_id, string $start_time, string $end_time): bool
    {
        $stmt = $db->prepare('
            SELECT COUNT(*) 
            FROM Equipment_Reservation 
            WHERE equipment_id = ? 
              AND DATETIME(start_time) < DATETIME(?) 
              AND DATETIME(end_time) > DATETIME(?)
        ');
        $stmt->execute([$equipment_id, $end_time, $start_time]);
        $count = (int)$stmt->fetchColumn();

        return $count === 0;
    }

    public static function createReservation(PDO $db, int $user_id, int $equipment_id, string $start_time, string $end_time): bool
    {
        try {
            $start_time = str_replace('T', ' ', $start_time);
            $end_time = str_replace('T', ' ', $end_time);
            $stmt = $db->prepare('INSERT INTO Equipment_Reservation (user_id, equipment_id, start_time, end_time) VALUES (?, ?, ?, ?)');
            return $stmt->execute([$user_id, $equipment_id, $start_time, $end_time]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function deleteReservation(PDO $db, int $user_id, int $equipment_id): bool
    {
        $stmt = $db->prepare('DELETE FROM Equipment_Reservation WHERE user_id = ? AND equipment_id = ?');
        return $stmt->execute([$user_id, $equipment_id]);
    }

    public static function deleteExpired(PDO $db, string $current_time): bool
    {
        $stmt = $db->prepare('DELETE FROM Equipment_Reservation WHERE DATETIME(end_time) < DATETIME(?)');
        return $stmt->execute([$current_time]);
    }
}
