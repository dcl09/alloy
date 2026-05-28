<?php

declare(strict_types=1);

class Equipment
{
    public int $id;
    public string $category_name;
    public string $gym_name;
    public string $identifier;
    public string $status;
    public string $image_url;

    public function __construct(
        int $id,
        string $category_name,
        string $gym_name,
        string $identifier,
        string $status,
        string $image_url
    ) {
        $this->id = $id;
        $this->category_name = $category_name;
        $this->gym_name = $gym_name;
        $this->identifier = $identifier;
        $this->status = $status;
        $this->image_url = $image_url;
    }

    public static function getAll(PDO $db): array
    {
        $query = "SELECT e.id, c.name as category_name, g.name as gym_name, e.identifier, e.status, e.image_url
                  FROM Equipment e
                  JOIN Equipment_Category c ON e.category_id = c.id
                  JOIN Gym g ON e.gym_id = g.id
                  ORDER BY c.name ASC, e.identifier ASC";

        $stmt = $db->query($query);
        $equipments = [];

        while ($row = $stmt->fetch()) {
            $equipments[] = new self(
                (int)$row['id'],
                $row['category_name'],
                $row['gym_name'],
                $row['identifier'],
                $row['status'],
                $row['image_url']
            );
        }

        return $equipments;
    }

    public static function getCategories(PDO $db): array
    {
        $stmt = $db->query('SELECT name FROM Equipment_Category ORDER BY name ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
