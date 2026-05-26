<?php declare(strict_types=1);

class Review {
    public int $id;
    public int $user_id;
    public int $gym_class_id;
    public int $rating;
    public string $comment;
    public string $created_at;
    public string $gym_class_name;
    public string $user_name;

    public function __construct(
        int $id, int $user_id, int $gym_class_id, int $rating, 
        string $comment, string $created_at, string $gym_class_name, string $user_name = ''
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->gym_class_id = $gym_class_id;
        $this->rating = $rating;
        $this->comment = $comment;
        $this->created_at = $created_at;
        $this->gym_class_name = $gym_class_name;
        $this->user_name = $user_name;
    }

    // Fix: Unenrolling from past class retains eligibility
    public static function getEligibleClassesForUser(PDO $db, int $userId): array {
        $stmt = $db->prepare('
            SELECT DISTINCT gc.id, gc.name
            FROM Enrollment e
            JOIN Scheduled_Class sc ON e.class_schedule_id = sc.id
            JOIN Gym_Class gc ON sc.gym_class_id = gc.id
            WHERE e.user_id = ?
              AND (
                  (sc.start_time < datetime("now")) 
                  OR (sc.start_time >= datetime("now") AND e.status = "Enrolled")
              )
              AND gc.id NOT IN (SELECT gym_class_id FROM Review WHERE user_id = ?)
            ORDER BY gc.name ASC
        ');
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll();
    }

    public static function getAggregatedRatings(PDO $db): array {
        $stmt = $db->query('
            SELECT gc.id AS gym_class_id, gc.name, gc.image_url, gc.category,
                   ROUND(AVG(r.rating), 2) AS avg_rating,
                   COUNT(r.id) AS review_count
            FROM Gym_Class gc
            JOIN Review r ON gc.id = r.gym_class_id
            GROUP BY gc.id
            HAVING avg_rating IS NOT NULL
            ORDER BY avg_rating DESC, review_count DESC
        ');
        return $stmt->fetchAll();
    }

    public static function getRecentReviews(PDO $db, int $limit = 6): array {
        $stmt = $db->prepare('
            SELECT r.id, r.user_id, r.gym_class_id, r.rating, r.comment, r.created_at,
                   gc.name AS gym_class_name,
                   CASE WHEN u.last_name IS NULL THEN u.first_name ELSE u.first_name || " " || u.last_name END AS user_name
            FROM Review r
            JOIN Gym_Class gc ON r.gym_class_id = gc.id
            JOIN User u ON r.user_id = u.id
            ORDER BY r.created_at DESC
            LIMIT ?
        ');
        $stmt->execute([$limit]);
        $reviews = [];
        while ($row = $stmt->fetch()) {
            $reviews[] = new self(
                (int)$row['id'], (int)$row['user_id'], (int)$row['gym_class_id'],
                (int)$row['rating'], $row['comment'], $row['created_at'],
                $row['gym_class_name'], $row['user_name']
            );
        }
        return $reviews;
    }

    public static function getByUser(PDO $db, int $userId): array {
        $stmt = $db->prepare('
            SELECT r.id, r.user_id, r.gym_class_id, r.rating, r.comment, r.created_at,
                   gc.name AS gym_class_name
            FROM Review r
            JOIN Gym_Class gc ON r.gym_class_id = gc.id
            WHERE r.user_id = ?
            ORDER BY r.created_at DESC
        ');
        $stmt->execute([$userId]);
        $reviews = [];
        while ($row = $stmt->fetch()) {
            $reviews[] = new self(
                (int)$row['id'], (int)$row['user_id'], (int)$row['gym_class_id'],
                (int)$row['rating'], $row['comment'], $row['created_at'],
                $row['gym_class_name']
            );
        }
        return $reviews;
    }

    public static function create(PDO $db, int $userId, int $gymClassId, int $rating, string $comment): bool {
        $stmt = $db->prepare('INSERT INTO Review (user_id, gym_class_id, rating, comment) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$userId, $gymClassId, $rating, $comment]);
    }

    public static function getById(PDO $db, int $reviewId): ?Review {
        $stmt = $db->prepare('
            SELECT r.id, r.user_id, r.gym_class_id, r.rating, r.comment, r.created_at,
                   gc.name AS gym_class_name
            FROM Review r
            JOIN Gym_Class gc ON r.gym_class_id = gc.id
            WHERE r.id = ?
        ');
        $stmt->execute([$reviewId]);
        $row = $stmt->fetch();
        if (!$row) return null;
        return new self(
            (int)$row['id'],
            (int)$row['user_id'],
            (int)$row['gym_class_id'],
            (int)$row['rating'],
            $row['comment'],
            $row['created_at'],
            $row['gym_class_name']
        );
    }

    public static function update(PDO $db, int $reviewId, int $userId, int $rating, string $comment): bool {
        $stmt = $db->prepare('UPDATE Review SET rating = ?, comment = ? WHERE id = ? AND user_id = ?');
        return $stmt->execute([$rating, $comment, $reviewId, $userId]);
    }

    public static function delete(PDO $db, int $reviewId, int $userId): bool {
        $stmt = $db->prepare('DELETE FROM Review WHERE id = ? AND user_id = ?');
        return $stmt->execute([$reviewId, $userId]);
    }

}
