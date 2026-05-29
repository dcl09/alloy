<?php

declare(strict_types=1);

class AdminUsersController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $all_users = User::getAll($db);

        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        $errorMessagerMessage = $_SESSION['error_message'] ?? "";
        unset($_SESSION['error_message']);

        return [$all_users, $successMessage, $errorMessagerMessage];
    }
}
