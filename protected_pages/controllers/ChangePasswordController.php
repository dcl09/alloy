<?php

declare(strict_types=1);

require_once(__DIR__ . '/ProfileTabController.php');

class ChangePasswordController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        return [];
    }
}