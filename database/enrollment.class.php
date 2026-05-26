<?php

declare(strict_types=1);

class Enrollment
{
    public int $id;
    public int $user_id;
    public int $class_schedule_id;
    public string $status;
    public string $created_at;

    public function __construct(
        int $id,
        int $user_id,
        int $class_schedule_id,
        string $status,
        string $created_at
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->class_schedule_id = $class_schedule_id;
        $this->status = $status;
        $this->created_at = $created_at;
    }

    // Número de inscritos por aula
    public static function getEnrollmentCounts(PDO $db): array
    {
        $query = "SELECT class_schedule_id, COUNT(*) as total 
                  FROM Enrollment 
                  WHERE status = 'Enrolled' 
                  GROUP BY class_schedule_id";

        $stmt = $db->query($query);
        $counts = [];

        while ($row = $stmt->fetch()) {
            $counts[(int)$row['class_schedule_id']] = (int)$row['total'];
        }

        return $counts;
    }

    // Ids das aulas onde user está inscrito
    public static function getUserBookedClassIds(PDO $db, int $userId): array
    {
        $query = "SELECT class_schedule_id 
                  FROM Enrollment 
                  WHERE user_id = ? AND status = 'Enrolled'";

        $stmt = $db->prepare($query);
        $stmt->execute([$userId]);

        $bookedIds = [];
        while ($row = $stmt->fetch()) {
            $bookedIds[] = (int)$row['class_schedule_id'];
        }

        return $bookedIds;
    }

    // Inscrever user numa aula
    public static function createEnrollment(PDO $db, int $userId, int $classScheduleId): bool
    {
        $query = "INSERT INTO Enrollment (user_id, class_schedule_id) VALUES (?, ?)";
        $stmt = $db->prepare($query);
        return $stmt->execute([$userId, $classScheduleId]);
    }

    // Cancelar inscrição
    public static function deleteEnrollment(PDO $db, int $userId, int $classScheduleId): bool
    {
        $query = "DELETE FROM Enrollment WHERE user_id = ? AND class_schedule_id = ?";
        $stmt = $db->prepare($query);
        return $stmt->execute([$userId, $classScheduleId]);
    }
}
