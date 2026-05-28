<?php

declare(strict_types=1);

class Gym
{
    public int $id;
    public string $name;
    public string $location;

    public function __construct(int $id, string $name, string $location)
    {
        $this->id = $id;
        $this->name = $name;
        $this->location = $location;
    }

    public static function getAll(PDO $db): array
    {
        $stmt = $db->query('SELECT * FROM Gym ORDER BY name ASC');
        $gyms = [];

        while ($row = $stmt->fetch()) {
            $gyms[] = new self(
                (int)$row['id'],
                $row['name'],
                $row['location']
            );
        }

        return $gyms;
    }
}
