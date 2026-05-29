<?php

declare(strict_types=1);

class TrainerDataController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        return [$user, $successMessage];
    }
}
