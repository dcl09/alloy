<?php

declare(strict_types=1);

class ProfileSettingsController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Profile Settings';
        $subtitle = 'Profile & Security';

        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        $errorMessage = $_SESSION['error_message'] ?? "";
        unset($_SESSION['error_message']);

        return [$user, $successMessage, $errorMessage, $title, $subtitle];
    }
}
