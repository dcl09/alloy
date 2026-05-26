<?php
require_once(__DIR__ . '/gym_class.class.php');

class ScheduledClass
{
    public int $id;
    public int $gym_class_id;
    public int $trainer_id;
    public int $gym_id;
    public string $start_time;
    public string $end_time;
    public int $capacity;
    public string $status;
    public int $current_enrolled = 0;

    public GymClass $gymClass;
    public string $trainer_name;

    public function __construct(
        int $id,
        int $gym_class_id,
        int $trainer_id,
        int $gym_id,
        string $start_time,
        string $end_time,
        int $capacity,
        string $status,
        GymClass $gymClass,
        string $trainer_name,
        int $current_enrolled
    ) {
        $this->id = $id;
        $this->gym_class_id = $gym_class_id;
        $this->trainer_id = $trainer_id;
        $this->gym_id = $gym_id;
        $this->start_time = $start_time;
        $this->end_time = $end_time;
        $this->capacity = $capacity;
        $this->status = $status;
        $this->gymClass = $gymClass;
        $this->trainer_name = $trainer_name;
        $this->current_enrolled = $current_enrolled;
    }

    public static function getUpcomingClasses(PDO $db): array
    {
        $query = "SELECT cs.*, 
                 cc.name AS class_name, cc.description AS class_desc, cc.image_url AS class_img,
                 cc.category AS class_category,
                 CASE 
                    WHEN u.last_name IS NULL THEN u.first_name 
                    ELSE u.first_name || ' ' || u.last_name 
                 END AS trainer_name,
                 (SELECT COUNT(*) FROM Enrollment e WHERE e.class_schedule_id = cs.id AND e.status = 'Enrolled') AS current_enrolled
          FROM Scheduled_Class cs
          JOIN Gym_Class cc ON cs.gym_class_id = cc.id
          JOIN User u ON cs.trainer_id = u.id
          WHERE cs.status = 'Scheduled'
          ORDER BY cs.start_time ASC";

        $stmt = $db->query($query);
        $scheduledClasses = [];

        while ($row = $stmt->fetch()) {
            $gymClassObj = new GymClass(
                (int)$row['gym_class_id'],
                $row['class_name'],
                $row['class_desc'] ?? '',
                $row['class_img'] ?? '',
                $row['class_category'] ?? ''
            );

            $scheduledClasses[] = new ScheduledClass(
                (int)$row['id'],
                (int)$row['gym_class_id'],
                (int)$row['trainer_id'],
                (int)$row['gym_id'],
                $row['start_time'],
                $row['end_time'],
                (int)$row['capacity'],
                $row['status'],
                $gymClassObj,
                $row['trainer_name'],
                (int)$row['current_enrolled']
            );
        }

        return $scheduledClasses;
    }

    public static function getEnrolledClassesByUser(PDO $db, int $user_id): array
    {
        $query = "SELECT cs.*, 
                 cc.name AS class_name, cc.description AS class_desc, cc.image_url AS class_img,
                 cc.category AS class_category,
                 CASE 
                    WHEN u.last_name IS NULL THEN u.first_name 
                    ELSE u.first_name || ' ' || u.last_name 
                 END AS trainer_name,
                 (SELECT COUNT(*) FROM Enrollment e2 WHERE e2.class_schedule_id = cs.id AND e2.status = 'Enrolled') AS current_enrolled
          FROM Scheduled_Class cs
          JOIN Gym_Class cc ON cs.gym_class_id = cc.id
          JOIN User u ON cs.trainer_id = u.id
          JOIN Enrollment e ON cs.id = e.class_schedule_id
          WHERE e.user_id = ? AND e.status = 'Enrolled' AND cs.status = 'Scheduled'
          ORDER BY cs.start_time ASC";

        $stmt = $db->prepare($query);
        $stmt->execute([$user_id]);

        $scheduledClasses = [];
        while ($row = $stmt->fetch()) {
            $gymClassObj = new GymClass(
                (int)$row['gym_class_id'],
                $row['class_name'],
                $row['class_desc'] ?? '',
                $row['class_img'] ?? '',
                $row['class_category'] ?? ''
            );

            $scheduledClasses[] = new ScheduledClass(
                (int)$row['id'],
                (int)$row['gym_class_id'],
                (int)$row['trainer_id'],
                (int)$row['gym_id'],
                $row['start_time'],
                $row['end_time'],
                (int)$row['capacity'],
                $row['status'],
                $gymClassObj,
                $row['trainer_name'],
                (int)$row['current_enrolled']
            );
        }
        return $scheduledClasses;
    }
}
