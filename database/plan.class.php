<?php

declare(strict_types=1);

class Plan
{
    public static function getAll(PDO $db): array
    {
        return $db->query("SELECT id, name FROM Plan")->fetchAll(PDO::FETCH_ASSOC);
    }
}
