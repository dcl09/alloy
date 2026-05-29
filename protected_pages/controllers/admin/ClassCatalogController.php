<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../../database/gym_class.class.php');

class ClassCatalogController implements ProfileTabController
{
    public function getTemplateArgs(PDO $db, User $user): array
    {
        $classes = GymClass::getAll($db);
        $edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : null;

        $edit_class = null;
        if ($edit_id) {
            $edit_class = GymClass::getById($db, $edit_id);
        }

        $successMessage = $_SESSION['success_message'] ?? "";
        unset($_SESSION['success_message']);

        $errorMessage = $_SESSION['erro'] ?? "";
        unset($_SESSION['erro']);

        return [$classes, $edit_class, $successMessage, $errorMessage];
    }
}
