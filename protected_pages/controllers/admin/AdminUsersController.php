<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../database/plan.class.php');

class AdminUsersController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $all_users = User::getAll($db);

        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        $errorMessagerMessage = $_SESSION['error_message'] ?? "";
        unset($_SESSION['error_message']);

        $plans = Plan::getAll($db);

        return [$all_users, $successMessage, $errorMessagerMessage, $plans];
    }
}
