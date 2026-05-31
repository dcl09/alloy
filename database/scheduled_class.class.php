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
    public array $students = [];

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
        date_default_timezone_set('Europe/Lisbon');
        $current_time = date('Y-m-d H:i:s');

        $query = "SELECT cs.*, cc.name AS class_name, cc.description AS class_desc, cc.image_url AS class_img, cc.category AS class_category,
        CASE WHEN u.last_name IS NULL THEN u.first_name ELSE u.first_name || ' ' || u.last_name END AS trainer_name,
        (SELECT COUNT(*) FROM Enrollment e WHERE e.class_schedule_id = cs.id AND e.status = 'Enrolled') AS current_enrolled,
        (SELECT ROUND(AVG(r.rating), 2) FROM Review r WHERE r.gym_class_id = cc.id) AS avg_rating,
        (SELECT COUNT(r2.id) FROM Review r2 WHERE r2.gym_class_id = cc.id) AS review_count
        FROM Scheduled_Class cs
        JOIN Gym_Class cc ON cs.gym_class_id = cc.id
        JOIN User u ON cs.trainer_id = u.id
        WHERE cs.status = 'Scheduled' AND DATETIME(cs.end_time) >= DATETIME(?)
        ORDER BY cs.start_time ASC";

        $stmt = $db->prepare($query);
        $stmt->execute([$current_time]);
        $scheduledClasses = [];

        while ($row = $stmt->fetch()) {
            $gymClassObj = new GymClass(
                (int)$row['gym_class_id'],
                $row['class_name'],
                $row['class_desc'] ?? '',
                $row['class_img'] ?? '',
                $row['class_category'] ?? '',
                $row['avg_rating'] !== null ? (float)$row['avg_rating'] : null,
                $row['review_count'] !== null ? (int)$row['review_count'] : null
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
    public static function getByTrainerWithEnrollments(PDO $db, int $trainer_id, string $trainer_name): array
    {
        $stmt = $db->prepare("
            SELECT sc.*, gc.name AS class_name, gc.description AS class_desc, gc.image_url AS class_img, gc.category AS class_category,
            su.first_name, su.last_name, su.profile_image_url,
            (SELECT ROUND(AVG(r.rating), 2) FROM Review r WHERE r.gym_class_id = gc.id) AS avg_rating,
            (SELECT COUNT(r2.id) FROM Review r2 WHERE r2.gym_class_id = gc.id) AS review_count
            FROM Scheduled_Class sc
            JOIN Gym_Class gc ON sc.gym_class_id = gc.id
            LEFT JOIN Enrollment e ON e.class_schedule_id = sc.id AND e.status = 'Enrolled'
            LEFT JOIN User su ON e.user_id = su.id AND su.is_active = 1 AND su.role = 'Member'
            WHERE sc.trainer_id = ? AND sc.status = 'Scheduled'
            ORDER BY sc.start_time ASC, su.first_name ASC
        ");
        $stmt->execute([$trainer_id]);
        $classes = [];

        while ($row = $stmt->fetch()) {
            $classId = (int)$row['id'];
            if (!isset($classes[$classId])) {
                $gymClass = new GymClass(
                    (int)$row['gym_class_id'],
                    $row['class_name'],
                    $row['class_desc'] ?? '',
                    $row['class_img'] ?? '',
                    $row['class_category'] ?? '',
                    $row['avg_rating'] !== null ? (float)$row['avg_rating'] : null,
                    $row['review_count'] !== null ? (int)$row['review_count'] : null
                );
                $classes[$classId] = new ScheduledClass(
                    (int)$row['id'],
                    (int)$row['gym_class_id'],
                    (int)$row['trainer_id'],
                    (int)$row['gym_id'],
                    $row['start_time'],
                    $row['end_time'],
                    (int)$row['capacity'],
                    $row['status'],
                    $gymClass,
                    $trainer_name,
                    0
                );
                $classes[$classId]->students = [];
            }
            if ($row['first_name'] !== null) {
                $classes[$classId]->students[] = [
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'profile_image_url' => $row['profile_image_url']
                ];
            }
        }
        return array_values($classes);
    }

    public static function getEnrolledClassesByUser(PDO $db, int $user_id): array
    {
        date_default_timezone_set('Europe/Lisbon');
        $current_time = date('Y-m-d H:i:s');

        $query = "SELECT cs.*, cc.name AS class_name, cc.description AS class_desc, cc.image_url AS class_img, cc.category AS class_category,
        CASE WHEN u.last_name IS NULL THEN u.first_name ELSE u.first_name || ' ' || u.last_name END AS trainer_name,
        (SELECT COUNT(*) FROM Enrollment e2 WHERE e2.class_schedule_id = cs.id AND e2.status = 'Enrolled') AS current_enrolled,
        (SELECT ROUND(AVG(r.rating), 2) FROM Review r WHERE r.gym_class_id = cc.id) AS avg_rating,
        (SELECT COUNT(r2.id) FROM Review r2 WHERE r2.gym_class_id = cc.id) AS review_count
        FROM Scheduled_Class cs
        JOIN Gym_Class cc ON cs.gym_class_id = cc.id
        JOIN User u ON cs.trainer_id = u.id
        JOIN Enrollment e ON cs.id = e.class_schedule_id
        WHERE e.user_id = ? AND e.status = 'Enrolled' AND cs.status = 'Scheduled' AND DATETIME(cs.end_time) >= DATETIME(?)
        ORDER BY cs.start_time ASC";

        $stmt = $db->prepare($query);
        $stmt->execute([$user_id, $current_time]);
        $scheduledClasses = [];

        while ($row = $stmt->fetch()) {
            $gymClassObj = new GymClass(
                (int)$row['gym_class_id'],
                $row['class_name'],
                $row['class_desc'] ?? '',
                $row['class_img'] ?? '',
                $row['class_category'] ?? '',
                $row['avg_rating'] !== null ? (float)$row['avg_rating'] : null,
                $row['review_count'] !== null ? (int)$row['review_count'] : null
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
    public static function getAllForAdmin(PDO $db): array
    {
        $query = "SELECT cs.*, cc.name AS class_name, cc.description AS class_desc, cc.image_url AS class_img, cc.category AS class_category,
        CASE WHEN u.last_name IS NULL THEN u.first_name ELSE u.first_name || ' ' || u.last_name END AS trainer_name,
        (SELECT COUNT(*) FROM Enrollment e WHERE e.class_schedule_id = cs.id AND e.status = 'Enrolled') AS current_enrolled
        FROM Scheduled_Class cs
        JOIN Gym_Class cc ON cs.gym_class_id = cc.id
        JOIN User u ON cs.trainer_id = u.id
        ORDER BY cs.start_time DESC";

        $stmt = $db->query($query);
        $scheduledClasses = [];

        while ($row = $stmt->fetch()) {
            $gymClassObj = new GymClass(
                (int)$row['gym_class_id'],
                $row['class_name'],
                $row['class_desc'] ?? '',
                $row['class_img'] ?? '',
                $row['class_category'] ?? '',
                null,
                null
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

    public static function getByIdForAdmin(PDO $db, int $id): ?ScheduledClass
    {
        $query = "SELECT cs.*, cc.name AS class_name, cc.description AS class_desc, cc.image_url AS class_img, cc.category AS class_category,
        CASE WHEN u.last_name IS NULL THEN u.first_name ELSE u.first_name || ' ' || u.last_name END AS trainer_name
        FROM Scheduled_Class cs
        JOIN Gym_Class cc ON cs.gym_class_id = cc.id
        JOIN User u ON cs.trainer_id = u.id
        WHERE cs.id = ?";

        $stmt = $db->prepare($query);
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        $gymClassObj = new GymClass(
            (int)$row['gym_class_id'],
            $row['class_name'],
            $row['class_desc'] ?? '',
            $row['class_img'] ?? '',
            $row['class_category'] ?? '',
            null,
            null
        );

        return new ScheduledClass(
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
            0
        );
    }

    public static function updateSchedule(PDO $db, int $id, int $trainer_id, string $start_time, string $end_time, int $capacity, string $status): bool
    {
        $start_time = str_replace('T', ' ', $start_time);
        $end_time = str_replace('T', ' ', $end_time);
        $stmt = $db->prepare('UPDATE Scheduled_Class SET trainer_id = ?, start_time = ?, end_time = ?, capacity = ?, status = ? WHERE id = ?');
        return $stmt->execute([$trainer_id, $start_time, $end_time, $capacity, $status, $id]);
    }

    public static function createSchedule(PDO $db, int $gym_class_id, int $trainer_id, int $gym_id, string $start_time, string $end_time, int $capacity): bool
    {
        $start_time = str_replace('T', ' ', $start_time);
        $end_time = str_replace('T', ' ', $end_time);
        $stmt = $db->prepare('INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES (?, ?, ?, ?, ?, ?, "Scheduled")');
        return $stmt->execute([$gym_class_id, $trainer_id, $gym_id, $start_time, $end_time, $capacity]);
    }

    public static function deleteSchedule(PDO $db, int $id): bool
    {
        $stmt = $db->prepare('DELETE FROM Scheduled_Class WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
