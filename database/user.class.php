<?php

declare(strict_types=1);

class User
{
    public int $id;
    public string $username;
    public string $email;
    public string $firstName;
    public ?string $lastName;
    public ?string $profile_image_url;
    public string $role;
    public ?int $plan_id;
    public ?string $bio;
    public ?string $specializations;
    public int $is_active;
    public string $phone;

    public function __construct(
        int $id,
        string $username,
        string $email,
        string $firstName,
        ?string $lastName,
        ?string $profile_image_url,
        string $role,
        ?int $plan_id,
        ?string $bio,
        ?string $specializations,
        int $is_active,
        string $phone
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->profile_image_url = $profile_image_url;
        $this->role = $role;
        $this->plan_id = $plan_id;
        $this->bio = $bio;
        $this->specializations = $specializations;
        $this->is_active = $is_active;
        $this->phone = $phone;
    }

    public function getFullName(): string
    {
        return $this->lastName ? $this->firstName . ' ' . $this->lastName : $this->firstName;
    }

    public function getProfileImageUrl(): string
    {
        if (empty($this->profile_image_url)) {
            return '/img/profile/foto_de_perfil.png';
        }
        return '/' . ltrim($this->profile_image_url, '/');
    }

    public static function getById(PDO $db, int $id): ?User
    {
        $stmt = $db->prepare('SELECT * FROM User WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new self(
            (int)$row['id'],
            $row['username'],
            $row['email'],
            $row['first_name'],
            $row['last_name'],
            $row['profile_image_url'],
            $row['role'],
            $row['plan_id'] ? (int)$row['plan_id'] : null,
            $row['bio'],
            $row['specializations'],
            (int)$row['is_active'],
            $row['phone']
        );
    }

    public static function login(PDO $db, string $username, string $password): ?User
    {
        $stmt = $db->prepare('SELECT * FROM User WHERE username = ? AND is_active = 1');
        $stmt->execute([$username]);
        $row = $stmt->fetch();

        if (!$row) return null;

        if (!password_verify($password, $row['password'])) {
            return null;
        }

        return new self(
            (int)$row['id'],
            $row['username'],
            $row['email'],
            $row['first_name'],
            $row['last_name'],
            $row['profile_image_url'],
            $row['role'],
            $row['plan_id'] ? (int)$row['plan_id'] : null,
            $row['bio'],
            $row['specializations'],
            (int)$row['is_active'],
            $row['phone']
        );
    }

    public static function register(PDO $db, string $username, string $email, string $password, string $firstName, ?string $lastName, string $phone): bool
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $db->prepare('INSERT INTO User (username, email, password, first_name, last_name, phone, role, is_active) VALUES (?, ?, ?, ?, ?, ?, "Member", 1)');
        return $stmt->execute([$username, $email, $hashedPassword, $firstName, $lastName, $phone]);
    }

    public function save(PDO $db): bool
    {
        $this->firstName = trim(strip_tags($this->firstName));
        $this->lastName = $this->lastName ? trim(strip_tags($this->lastName)) : null;
        $this->email = filter_var($this->email, FILTER_SANITIZE_EMAIL);
        $this->phone = trim(strip_tags($this->phone));
        $this->bio = $this->bio ? trim(strip_tags($this->bio)) : null;
        $this->specializations = $this->specializations ? trim(strip_tags($this->specializations)) : null;

        $stmt = $db->prepare('
            UPDATE User SET first_name = ?, last_name = ?, email = ?, phone = ?, profile_image_url = ?, bio = ?, specializations = ?
            WHERE id = ?
        ');
        return $stmt->execute([
            $this->firstName,
            $this->lastName,
            $this->email,
            $this->phone,
            $this->profile_image_url,
            $this->bio,
            $this->specializations,
            $this->id
        ]);
    }

    static function getNamesTrainers(PDO $db): array
    {
        $stmt = $db->query('SELECT id, CASE 
                                WHEN u.last_name IS NULL THEN u.first_name
                                ELSE u.first_name || " " || u.last_name  
                            END AS trainer_name
                            FROM User as u WHERE role = "Trainer"');
        return $stmt->fetchAll();
    }

    static function getTrainersInfos(PDO $db): array
    {
        $stmt = $db->query('SELECT CASE 
                                WHEN u.last_name IS NULL THEN u.first_name
                                ELSE u.first_name || " " || u.last_name  
                            END AS trainer_name, bio AS trainer_bio
                            FROM User as u WHERE role = "Trainer"');
        return $stmt->fetchAll();
    }

    public static function getAll(PDO $db): array
    {
        $stmt = $db->query('SELECT * FROM User ORDER BY first_name ASC');
        $users = [];

        while ($row = $stmt->fetch()) {
            $users[] = new self(
                (int)$row['id'],
                $row['username'],
                $row['email'],
                $row['first_name'],
                $row['last_name'],
                $row['profile_image_url'],
                $row['role'],
                $row['plan_id'] ? (int)$row['plan_id'] : null,
                $row['bio'],
                $row['specializations'],
                (int)$row['is_active'],
                $row['phone']
            );
        }

        return $users;
    }

    public static function toggleActive(PDO $db, int $id, int $current_status): bool
    {
        $new_status = ($current_status === 1) ? 0 : 1;

        $stmt = $db->prepare('UPDATE User SET is_active = ? WHERE id = ?');
        return $stmt->execute([$new_status, $id]);
    }

    public static function createByAdmin(PDO $db, string $username, string $email, string $password, string $first_name, string $last_name, string $role, string $phone): bool
    {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $db->prepare('
            INSERT INTO User (username, email, password, first_name, last_name, role, phone, is_active)
            VALUES (?, ?, ?, ?, ?, ?, ?, 1)
        ');

        return $stmt->execute([
            $username,
            $email,
            $password_hash,
            $first_name,
            $last_name,
            $role,
            $phone
        ]);
    }

    public static function updateByAdmin(PDO $db, int $id, string $username, string $email, string $firstName, ?string $lastName, string $phone, string $role, string $password, ?int $plan_id = null): bool
    {
        $firstName = trim(strip_tags($firstName));
        $lastName = $lastName ? trim(strip_tags($lastName)) : null;
        $phone = trim(strip_tags($phone));
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);

        if (!empty($password)) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare('
                UPDATE User 
                SET username = ?, email = ?, first_name = ?, last_name = ?, phone = ?, role = ?, password = ?, plan_id = ?
                WHERE id = ?
            ');
            return $stmt->execute([$username, $email, $firstName, $lastName, $phone, $role, $password_hash, $plan_id, $id]);
        }

        $stmt = $db->prepare('
            UPDATE User 
            SET username = ?, email = ?, first_name = ?, last_name = ?, phone = ?, role = ?, plan_id = ?
            WHERE id = ?
        ');
        return $stmt->execute([$username, $email, $firstName, $lastName, $phone, $role, $plan_id, $id]);
    }
}