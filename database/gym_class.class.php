<?php
class GymClass {
    public int $id;
    public string $name;
    public string $description;
    public string $image_url;
    public string $category;
    public ?float $avg_rating;
    public ?int $review_count;

    public function __construct(
        int $id, 
        string $name, 
        string $description, 
        string $image_url, 
        string $category, 
        ?float $avg_rating = null, 
        ?int $review_count = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->image_url = $image_url;
        $this->category = $category;
        $this->avg_rating = $avg_rating;
        $this->review_count = $review_count;
    }

    public static function getAll(PDO $db): array {
        $stmt = $db->query('SELECT * FROM Gym_Class ORDER BY name ASC');
        $classes = [];
        while ($row = $stmt->fetch()) {
            $classes[] = new self(
                (int)$row['id'],
                $row['name'],
                $row['description'],
                $row['image_url'],
                $row['category'],
                null,
                null
            );
        }
        return $classes;
    }

    public static function getById(PDO $db, int $id): ?GymClass {
        $stmt = $db->prepare('SELECT * FROM Gym_Class WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) return null;
        return new self(
            (int)$row['id'],
            $row['name'],
            $row['description'],
            $row['image_url'],
            $row['category'],
            null,
            null
        );
    }

    public static function create(PDO $db, string $name, string $description, string $image_url, string $category): bool {
        $stmt = $db->prepare('INSERT INTO Gym_Class (name, description, image_url, category) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$name, $description, $image_url, $category]);
    }

    public static function update(PDO $db, int $id, string $name, string $description, string $image_url, string $category): bool {
        $stmt = $db->prepare('UPDATE Gym_Class SET name = ?, description = ?, image_url = ?, category = ? WHERE id = ?');
        return $stmt->execute([$name, $description, $image_url, $category, $id]);
    }

    public static function delete(PDO $db, int $id): bool {
        $stmt = $db->prepare('DELETE FROM Gym_Class WHERE id = ?');
        return $stmt->execute([$id]);
    }
}