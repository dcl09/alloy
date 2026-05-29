<?php

declare(strict_types=1);

class TrainerOverviewController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Overview';
        $subtitle = 'Trainer Dashboard';

        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        $errorMessage = $_SESSION['error_message'] ?? "";
        unset($_SESSION['error_message']);

        return [$user, $successMessage, $errorMessage, $title, $subtitle];
    }
}
