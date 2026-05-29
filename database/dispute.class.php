<?php

declare(strict_types=1);

class Dispute
{
    public int $id;
    public int $user_id;
    public string $type;
    public string $description;
    public string $status;
    public string $created_at;
    public string $user_fullname;

    public function __construct(
        int $id,
        int $user_id,
        string $type,
        string $description,
        string $status,
        string $created_at,
        string $user_fullname = ''
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->type = $type;
        $this->description = $description;
        $this->status = $status;
        $this->created_at = $created_at;
        $this->user_fullname = $user_fullname;
    }

    public static function create(PDO $db, int $userId, string $type, string $description): bool
    {
        $stmt = $db->prepare('INSERT INTO Dispute (user_id, type, description, status) VALUES (?, ?, ?, "Open")');
        return $stmt->execute([$userId, $type, $description]);
    }

    public static function getByUserId(PDO $db, int $userId): array
    {
        $stmt = $db->prepare('SELECT * FROM Dispute WHERE user_id = ? ORDER BY created_at DESC');
        $stmt->execute([$userId]);
        $tickets = [];

        while ($row = $stmt->fetch()) {
            $tickets[] = new self(
                (int)$row['id'],
                (int)$row['user_id'],
                $row['type'],
                $row['description'],
                $row['status'],
                $row['created_at']
            );
        }

        return $tickets;
    }

    public static function getAllForAdmin(PDO $db): array
    {
        $stmt = $db->query('
            SELECT d.*, CASE WHEN u.last_name IS NULL THEN u.first_name ELSE u.first_name || \' \' || u.last_name END AS user_fullname
            FROM Dispute d
            JOIN User u ON d.user_id = u.id
            ORDER BY d.created_at DESC
        ');
        $tickets = [];

        while ($row = $stmt->fetch()) {
            $tickets[] = new self(
                (int)$row['id'],
                (int)$row['user_id'],
                $row['type'],
                $row['description'],
                $row['status'],
                $row['created_at'],
                $row['user_fullname']
            );
        }

        return $tickets;
    }

    public static function updateStatus(PDO $db, int $id, string $status): bool
    {
        $stmt = $db->prepare('UPDATE Dispute SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }
}