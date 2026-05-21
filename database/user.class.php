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
    public ?string $specialization;
    public int $is_active;

    public function __construct(
        int $id,
        string $username,
        string $email,
        string $firstName,
        ?string $lastName = null,
        ?string $profile_image_url = null,
        string $role = 'Member',
        ?int $plan_id = null,
        ?string $bio = null,
        ?string $specialization = null,
        int $is_active = 1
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
        $this->specialization = $specialization;
        $this->is_active = $is_active;
    }

    public function name(): string
    {
        return $this->lastName === null ? $this->firstName : $this->firstName . ' ' . $this->lastName;
    }
    public function getProfilePictureUrl(): string
    {
        if (!empty($this->profile_image_url)) {
            return $this->profile_image_url;
        }

        $fullName = $this->name();
        return "https://ui-avatars.com/api/?name=" . urlencode($fullName) . "&background=random&color=fff";
    }
    function save(PDO $db)
    {
        $stmt = $db->prepare('
        UPDATE User SET first_name = ?, last_name = ?
        WHERE id = ?
      ');

        $stmt->execute(array($this->firstName, $this->lastName, $this->id));
    }

    static function getNamesTrainers(PDO $db): array
    {
        $stmt = $db->query('SELECT CASE 
                                WHEN u.last_name IS NULL THEN u.first_name
                                ELSE u.first_name || " " || u.last_name  
                            END AS trainer_name
                            FROM User as u WHERE role = "Trainer"');
        return $stmt->fetchAll();
    }
}
