<?php

declare(strict_types=1);

class AdminOverviewController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $title = 'Overview';
        $subtitle = 'General Statistics';
        
        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        return [$user, $successMessage, $title, $subtitle];
    }
}